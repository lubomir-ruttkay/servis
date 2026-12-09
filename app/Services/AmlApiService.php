<?php

namespace App\Services;

use App\Models\LocationsLocation;
use App\Models\RvoAmlcheck;
use App\Models\UsersUser;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class AmlApiService
{
    public function checkPerson(
        string $firstName,
        string $lastName,
        string $idNumber,
        string $idCountry,
        ?string $birthDate,
        ?string $birthNumber,
        ?UsersUser $user,
        ?LocationsLocation $location,
        ?string $ip
    ): array {
        $cleanFirstName = trim($firstName);
        $cleanLastName = trim($lastName);
        $cleanIdNumber = $idNumber !== '' ? trim($idNumber) : '';
        $cleanIdCountry = $idCountry !== '' ? strtoupper(trim($idCountry)) : '';
        $cleanBirthNumber = $birthNumber !== null ? trim($birthNumber) : '';
        $formattedBirthDate = $this->formatBirthDate(
            $birthDate,
            $cleanBirthNumber !== '' ? $cleanBirthNumber : null
        );

        $check = $this->createInitialCheckRecord(
            firstName: $cleanFirstName,
            lastName: $cleanLastName,
            idNumber: $cleanIdNumber !== '' ? $cleanIdNumber : '',
            idCountry: $cleanIdCountry !== '' ? $cleanIdCountry : '',
            birthDate: $formattedBirthDate,
            birthNumber: $cleanBirthNumber !== '' ? $cleanBirthNumber : null,
            user: $user,
            location: $location,
            ip: $ip
        );

        $settings = $this->resolveAmlSettings($location);
        $url = trim((string) ($settings['url'] ?? ''));

        if ($url === '') {
            Log::warning('AML URL is not configured', ['check_id' => $check->id]);

            return [
                'ok' => false,
                'status_code' => 'ERROR',
                'status' => 'failed',
                'result' => null,
                'data' => null,
                'check' => $check,
                'error' => trans('Nie je nakonfigurovana URL sluzby AML.'),
            ];
        }

        $fullName = trim("{$cleanFirstName} {$cleanLastName}");
        $payload = [
            'subjectList' => [
                [
                    'subject' => $fullName,
                    'subjectId' => $cleanBirthNumber !== '' ? $cleanBirthNumber : null,
                    'birthDate' => $formattedBirthDate,
                    'cardId' => $cleanIdNumber !== '' ? $cleanIdNumber : null,
                    'country' => $cleanIdCountry !== '' ? $cleanIdCountry : null,
                ],
            ],
            'requestId' => $check->id,
            'apiUser' => $settings['api_user'],
            'apiUserAffiliate' => $settings['api_user_affiliate'],
            'apiKey' => $settings['api_key'],
        ];

        try {
            $response = Http::timeout((int) config('services.rvo.aml_timeout', config('services.rvo.timeout', 10)))
                ->withHeaders([
                    'Content-Type' => 'application/json; charset=utf-8',
                ])
                ->acceptJson()
                ->post($url, $payload);

            $rawBody = $response->body();
            $statusCode = $response->status();

            $this->updateCheckFromResponse($check, $statusCode, $rawBody, $response->json());

            if ($statusCode !== 200) {
                Log::warning('AML non-200 response', [
                    'check_id' => $check->id,
                    'status' => $statusCode,
                    'body' => mb_substr($rawBody, 0, 1000),
                ]);

                return [
                    'ok' => false,
                    'status_code' => (string) $statusCode,
                    'status' => 'failed',
                    'result' => null,
                    'data' => $rawBody,
                    'check' => $check,
                    'error' => trans('Sluzba AML neodpoveda spravne.'),
                ];
            }

            $json = $response->json();
            if (!is_array($json)) {
                Log::warning('AML invalid JSON response', [
                    'check_id' => $check->id,
                    'body' => mb_substr($rawBody, 0, 1000),
                ]);

                return [
                    'ok' => false,
                    'status_code' => (string) $statusCode,
                    'status' => 'failed',
                    'result' => null,
                    'data' => $rawBody,
                    'check' => $check,
                    'error' => trans('Sluzba AML nevracia spravne udaje.'),
                ];
            }

            return [
                'ok' => true,
                'status_code' => (string) $statusCode,
                'status' => (string) $check->status,
                'result' => (string) $check->result,
                'data' => $rawBody,
                'check' => $check,
                'error' => null,
            ];
        } catch (\Throwable $e) {
            Log::warning('AML check failed', [
                'check_id' => $check->id,
                'message' => $e->getMessage(),
                'url' => $url,
            ]);

            $this->saveCheckIfPossible($check, ['status' => 'failed']);

            return [
                'ok' => false,
                'status_code' => 'ERROR',
                'status' => 'failed',
                'result' => null,
                'data' => null,
                'check' => $check,
                'error' => trans('Overovanie osoby v AML zlyhalo.'),
            ];
        }
    }

    private function createInitialCheckRecord(
        string $firstName,
        string $lastName,
        ?string $idNumber,
        ?string $idCountry,
        ?string $birthDate,
        ?string $birthNumber,
        ?UsersUser $user,
        ?LocationsLocation $location,
        ?string $ip
    ): RvoAmlcheck {
        $check = new RvoAmlcheck();
        $table = $check->getTable();
        $now = now();

        $attributes = [
            'user_id' => $user?->id,
            'location_id' => $location?->id,
            'ip' => $ip,
            'first_name' => $firstName,
            'last_name' => $lastName,
            'id_number' => $idNumber,
            'id_country' => $idCountry,
            'birth_date' => $birthDate,
            'birth_number' => $birthNumber,
            'status' => 'failed',
            'created' => $now,
            'modified' => $now,
        ];

        foreach ($attributes as $column => $value) {
            if (Schema::hasColumn($table, $column)) {
                $check->{$column} = $value;
            }
        }

        $check->save();

        return $check;
    }

    private function updateCheckFromResponse(RvoAmlcheck $check, int $statusCode, string $rawBody, mixed $json): void
    {
        $table = $check->getTable();
        $updates = [
            'status_code' => $statusCode,
            'modified' => now(),
        ];

        if ($statusCode === 200) {
            $hasMatch = false;

            if (is_array($json)) {
                $items = array_is_list($json) ? $json : [$json];
                foreach ($items as $item) {
                    if (is_array($item) && isset($item['totalMatches']) && (int) $item['totalMatches'] > 0) {
                        $hasMatch = true;
                        break;
                    }
                }
            }

            $updates['status'] = 'success';
            $updates['result'] = $hasMatch ? 'True' : 'False';
            $updates['data'] = $rawBody;
        }

        foreach ($updates as $column => $value) {
            if (Schema::hasColumn($table, $column)) {
                $check->{$column} = $value;
            }
        }

        $check->save();
    }

    private function saveCheckIfPossible(RvoAmlcheck $check, array $updates): void
    {
        $table = $check->getTable();
        $updates['modified'] = now();

        foreach ($updates as $column => $value) {
            if (Schema::hasColumn($table, $column)) {
                $check->{$column} = $value;
            }
        }

        $check->save();
    }

    private function resolveAmlSettings(?LocationsLocation $location): array
    {
        $url = (string) config('services.rvo.aml_url', '');
        $apiKey = (string) config('services.rvo.aml_api_key', '');
        $apiUserAffiliate = null;
        $apiUser = $location?->cr_id;

        $row = $this->fetchDefaultAmlSettingsRow();
        if ($row !== null) {
            if (!empty($row->url)) {
                $url = (string) $row->url;
            }
            if (!empty($row->api_key)) {
                $apiKey = (string) $row->api_key;
            }
            if (isset($row->api_user_affiliate) && (string) $row->api_user_affiliate !== '') {
                $apiUserAffiliate = (string) $row->api_user_affiliate;
            }
            if (isset($row->api_user) && (string) $row->api_user !== '') {
                $apiUser = (string) $row->api_user;
            }
        }

        $operatorApiKey = $location?->locations_operator?->aml_api_key ?? null;
        if (!empty($operatorApiKey)) {
            $apiKey = (string) $operatorApiKey;
        }

        if ($location !== null && method_exists($location, 'aml_user_identifier')) {
            $apiUserAffiliate = $location->aml_user_identifier();
        }

        if ($location !== null && !empty($location->cr_id)) {
            $apiUser = $location->cr_id;
        }

        return [
            'url' => $url,
            'api_key' => $apiKey,
            'api_user_affiliate' => $apiUserAffiliate,
            'api_user' => $apiUser,
        ];
    }

    private function fetchDefaultAmlSettingsRow(): ?object
    {
        foreach ([\App\Models\RvoAmlsetting::class, \App\Models\RvoAmlsettings::class] as $modelClass) {
            if (class_exists($modelClass)) {
                $query = $modelClass::query();
                $table = (new $modelClass())->getTable();

                if (Schema::hasColumn($table, 'default')) {
                    $query->orderByDesc('default');
                }
                if (Schema::hasColumn($table, 'created')) {
                    $query->orderByDesc('created');
                }

                $record = $query->orderByDesc('id')->first();
                if ($record !== null) {
                    return (object) $record->getAttributes();
                }
            }
        }

        if (Schema::hasTable('rvo_amlsettings')) {
            $query = DB::table('rvo_amlsettings');
            if (Schema::hasColumn('rvo_amlsettings', 'default')) {
                $query->orderByDesc('default');
            }
            if (Schema::hasColumn('rvo_amlsettings', 'created')) {
                $query->orderByDesc('created');
            }

            return $query->orderByDesc('id')->first();
        }

        return null;
    }

    private function formatBirthDate(?string $birthDate, ?string $birthNumber): ?string
    {
        $raw = $birthDate !== null ? trim($birthDate) : '';

        if ($raw !== '') {
            try {
                return Carbon::parse($raw)->format('Y-m-d');
            } catch (\Throwable) {
                return $raw;
            }
        }

        if ($birthNumber !== null && preg_match('/^(\d{2})(\d{2})(\d{2})/', preg_replace('/\D+/', '', $birthNumber) ?? '', $m) === 1) {
            $yearTwo = (int) $m[1];
            $monthRaw = (int) $m[2];
            $day = (int) $m[3];

            if ($monthRaw > 50) {
                $monthRaw -= 50;
            } elseif ($monthRaw > 20) {
                $monthRaw -= 20;
            }

            $currentTwo = (int) now()->format('y');
            $year = $yearTwo <= $currentTwo ? 2000 + $yearTwo : 1900 + $yearTwo;

            if (checkdate($monthRaw, $day, $year)) {
                return sprintf('%04d-%02d-%02d', $year, $monthRaw, $day);
            }
        }

        return null;
    }
}
