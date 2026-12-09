<?php

namespace App\Services;

use App\Models\LocationsLocation;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RvoApiService
{
    public function checkPerson(
        string $firstName,
        string $lastName,
        ?string $birthNumber,
        ?string $birthDateYmd,
        ?LocationsLocation $location
    ): array
    {
        $url = (string) config('services.rvo.person_check_url');
        if ($url === '') {
            return [
                'ok' => false,
                'status_code' => 'ERROR',
                'status' => 'failed',
                'result' => null,
                'data' => null,
                'error' => trans('Nie je nakonfigurovana URL sluzby RVO.'),
            ];
        }

        $crId = (int) ($location?->cr_id ?? 0);
        $businessId = $crId === 0 ? (int) config('services.rvo.unknown_location_id', 0) : $crId;

        $isCasino = strtoupper((string) ($location?->locations_operator?->name ?? '')) === 'CBGMR';

        $certPathRaw = $isCasino
            ? (string) config('services.rvo.casino_cert_path', '')
            : (string) config('services.rvo.cert_path', '');

        $certPassword = $isCasino
            ? (string) config('services.rvo.casino_cert_password', '')
            : (string) config('services.rvo.cert_password', '');

        $certPath = $this->resolveRvoCertPath($certPathRaw);

        if ($certPathRaw !== '' && (!is_file($certPath) || !is_readable($certPath))) {
            Log::error('RVO cert file missing or not readable', [
                'raw' => $certPathRaw,
                'resolved' => $certPath,
                'is_casino' => $isCasino,
            ]);

            return [
                'ok' => false,
                'status_code' => 'ERROR',
                'status' => 'failed',
                'result' => null,
                'data' => null,
                'error' => trans('Overovanie osoby v RVO zlyhalo.'),
            ];
        }

        $cleanBirthNumber = $birthNumber !== null ? trim($birthNumber) : '';
        $cleanBirthDate = $birthDateYmd !== null ? trim($birthDateYmd) : '';

        $payload = [
            'name' => trim($firstName),
            'surname' => trim($lastName),
            'birth_number' => $cleanBirthNumber !== '' ? $cleanBirthNumber : null,
            'birth_date' => $cleanBirthNumber !== '' ? null : ($cleanBirthDate !== '' ? $cleanBirthDate : null),
            'business_id' => $businessId,
        ];

        $guzzleOptions = [];
        $tempFiles = [];

        try {
            if ($certPath !== '') {
                $pemData = $this->extractPemFromP12($certPath, $certPassword);
                if ($pemData !== null) {
                    $certTmp = tempnam(sys_get_temp_dir(), 'rvo_cert_');
                    $keyTmp = tempnam(sys_get_temp_dir(), 'rvo_key_');
                    if ($certTmp !== false && $keyTmp !== false) {
                        file_put_contents($certTmp, $pemData['cert']);
                        file_put_contents($keyTmp, $pemData['pkey']);
                        chmod($certTmp, 0600);
                        chmod($keyTmp, 0600);
                        $tempFiles[] = $certTmp;
                        $tempFiles[] = $keyTmp;

                        $guzzleOptions['cert'] = $certTmp;
                        $guzzleOptions['ssl_key'] = $certPassword !== ''
                            ? [$keyTmp, $certPassword]
                            : $keyTmp;
                    }
                } else {
                    $guzzleOptions['cert'] = $certPassword !== ''
                        ? [$certPath, $certPassword]
                        : $certPath;
                }
            }

            $response = Http::timeout((int) config('services.rvo.timeout', 10))
                ->withOptions($guzzleOptions)
                ->acceptJson()
                ->asJson()
                ->post($url, $payload);

            $rawBody = $response->body();
            $statusCode = (string) $response->status();

            if (!$response->successful()) {
                Log::warning('RVO non-2xx response', [
                    'status' => $statusCode,
                    'body' => mb_substr($rawBody, 0, 1000),
                    'business_id' => $businessId,
                ]);

                return [
                    'ok' => false,
                    'status_code' => $statusCode,
                    'status' => 'failed',
                    'result' => null,
                    'data' => $rawBody,
                    'error' => trans('Stranka Overit hraca neodpoveda spravne.'),
                ];
            }

            $json = $response->json();
            if (!is_array($json) || !isset($json['data']) || !array_key_exists('is_person_excluded', $json['data'])) {
                Log::warning('RVO invalid JSON structure', [
                    'status' => $statusCode,
                    'body' => mb_substr($rawBody, 0, 1000),
                ]);

                return [
                    'ok' => false,
                    'status_code' => $statusCode,
                    'status' => 'failed',
                    'result' => null,
                    'data' => $rawBody,
                    'error' => trans('Stranka overit hraca nevracia spravne udaje!'),
                ];
            }

            $excluded = filter_var($json['data']['is_person_excluded'], FILTER_VALIDATE_BOOLEAN);

            return [
                'ok' => true,
                'status_code' => $statusCode,
                'status' => (string) ($json['status'] ?? 'OK'),
                'result' => $excluded ? 'True' : 'False',
                'data' => $rawBody,
                'error' => null,
            ];
        } catch (\Throwable $e) {
            Log::warning('RVO check failed', [
                'message' => $e->getMessage(),
                'url' => $url,
            ]);

            return [
                'ok' => false,
                'status_code' => 'ERROR',
                'status' => 'failed',
                'result' => null,
                'data' => null,
                'error' => trans('Overovanie osoby v RVO zlyhalo.'),
            ];
        } finally {
            foreach ($tempFiles as $tmp) {
                if (is_file($tmp)) {
                    @unlink($tmp);
                }
            }
        }
    }

    private function extractPemFromP12(string $p12Path, string $password): ?array
    {
        if (!function_exists('openssl_pkcs12_read')) {
            return null;
        }

        $content = @file_get_contents($p12Path);
        if ($content === false) {
            return null;
        }

        $certs = [];
        if (!@openssl_pkcs12_read($content, $certs, $password)) {
            return null;
        }

        if (empty($certs['cert']) || empty($certs['pkey'])) {
            return null;
        }

        $certPem = (string) $certs['cert'];
        if (!empty($certs['extracerts']) && is_array($certs['extracerts'])) {
            foreach ($certs['extracerts'] as $extra) {
                $certPem .= "\n" . (string) $extra;
            }
        }

        return [
            'cert' => $certPem,
            'pkey' => (string) $certs['pkey'],
        ];
    }

    private function resolveRvoCertPath(string $path): string
    {
        $trimmed = trim($path);

        if ($trimmed === '') {
            return '';
        }

        if (str_starts_with($trimmed, '/') || preg_match('/^[A-Za-z]:[\\\\\/]/', $trimmed) === 1) {
            return $trimmed;
        }

        $normalized = ltrim(str_replace('\\', '/', $trimmed), '/');
        if (str_starts_with($normalized, 'storage/app/')) {
            return base_path($normalized);
        }

        return storage_path('app/' . $normalized);
    }
}