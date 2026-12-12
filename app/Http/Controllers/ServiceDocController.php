<?php

namespace App\Http\Controllers;

use App\Models\ServicesService;
use App\Models\ServicesServicedoc;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ServiceDocController extends Controller
{
    private const COUNTER_FIELDS = [
        'p1010', 'p1011', 'p1020', 'p1021',
        'p1040', 'p1041', 'p1042', 'p1050', 'p1051', 'p1530',
        'p1010a', 'p1011a', 'p1020a', 'p1021a',
        'p1040a', 'p1041a', 'p1042a', 'p1050a', 'p1051a', 'p1530a',
        'p1', 'p2', 'p3', 'p4', 'p5', 'p6', 'p7', 'p8',
        'p1a', 'p2a', 'p3a', 'p4a', 'p5a', 'p6a', 'p7a', 'p8a',
    ];

    private function canManageService($user): bool
    {
        if (!$user) {
            return false;
        }

        return (bool) ($user->is_service ?? false)
            || (bool) ($user->is_superuser ?? false);
    }

    public function create(Request $request, int $id)
    {
        if (!$this->canManageService($request->user())) {
            return abort(401);
        }
        $service = ServicesService::with([
            'locations_location',
            'devices_device',
        ])->findOrFail($id);

        $location = $service->locations_location;

        $locationServices = ServicesService::query()
            ->when($service->location_id, fn ($q) => $q->where('location_id', $service->location_id))
            ->orderByDesc('id')
            ->get();

        $todayFormatted = Carbon::today()->format('d.m.Y');

        return view('services.create_sd', [
            'service' => $service,
            'location' => $location,
            'location_services' => $locationServices,
            'selected_service_ids' => [$service->id],
            'default_date' => $todayFormatted,
            'default_loc_code' => $location?->financial_code ?? '',
            'default_city' => $location?->city ?? '',
            'counter_fields' => self::COUNTER_FIELDS,
            'next_url' => (string) $request->query('next_url', ''),
        ]);
    }

    public function store(Request $request, int $id)
    {
        if (!$this->canManageService($request->user())) {
            return abort(401);
        }
        $service = ServicesService::with('locations_location')->findOrFail($id);

        $rules = [
            'services' => ['required', 'array', 'min:1'],
            'services.*' => ['integer'],
            'date' => ['nullable', 'string', 'max:20'],
            'loc_code' => ['nullable', 'string', 'max:100'],
            'city' => ['nullable', 'string', 'max:100'],
            'operator' => ['nullable', 'string', 'max:100'],
            'km' => ['nullable', 'integer'],
            'hour' => ['nullable', 'integer'],
            'client_name' => ['nullable', 'string', 'max:150'],
            'client_date' => ['nullable', 'string', 'max:20'],
            'claims' => ['nullable', 'string', 'max:2000'],
            'warranty_list' => ['nullable', 'string', 'max:2000'],
        ];

        foreach (self::COUNTER_FIELDS as $field) {
            $rules[$field] = ['nullable', 'integer'];
        }

        $validated = $request->validate($rules);

        $selectedServiceIds = array_map('intval', $validated['services'] ?? []);
        $selectedServices = ServicesService::query()
            ->whereIn('id', $selectedServiceIds)
            ->get();

        // Kontrola počtu náhradných dielov (max. 6 ks naprieč vybranými servismi)
        $parts = [];
        foreach ($selectedServices as $srv) {
            $srvParts = method_exists($srv, 'services_repairparts')
                ? $srv->services_repairparts
                : (method_exists($srv, 'parts') ? $srv->parts : collect());

            foreach ($srvParts as $part) {
                $parts[] = [
                    'name' => $part->name,
                    'ks' => $part->ks,
                ];
            }
        }

        if (count($parts) > 6) {
            return back()
                ->withInput()
                ->withErrors([
                    'services' => trans('Poce nahradnych dielov vo vami vybranych servisoch je vacsi ako 6ks, prosim odoberte servis.'),
                ]);
        }

        $parseDate = function (?string $raw): ?string {
            $val = trim((string) $raw);
            if ($val === '') {
                return null;
            }
            if (preg_match('/^\d{2}\.\d{2}\.\d{4}$/', $val)) {
                return Carbon::createFromFormat('d.m.Y', $val)->format('Y-m-d');
            }
            if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $val)) {
                return Carbon::createFromFormat('Y-m-d', $val)->format('Y-m-d');
            }
            return null;
        };

        $doc = new ServicesServicedoc();
        $docTable = $doc->getTable();

        if (Schema::hasColumn($docTable, 'user_id')) {
            $doc->user_id = $request->user()?->id;
        }
        if (Schema::hasColumn($docTable, 'service_id')) {
            $doc->service_id = $service->id;
        }
        if (Schema::hasColumn($docTable, 'location_id') && $service->location_id) {
            $doc->location_id = $service->location_id;
        }

        $doc->date = $parseDate($validated['date'] ?? null) ?? Carbon::today()->format('Y-m-d');
        $doc->loc_code = $validated['loc_code'] ?? null;
        $doc->city = $validated['city'] ?? null;
        $doc->operator = $validated['operator'] ?? 'UNIFIN';
        $doc->km = isset($validated['km']) && $validated['km'] !== null ? (int) $validated['km'] : null;
        $doc->hour = isset($validated['hour']) && $validated['hour'] !== null ? (int) $validated['hour'] : 0;
        $doc->client_name = $validated['client_name'] ?? 'UNIFIN';
        $doc->client_date = $parseDate($validated['client_date'] ?? null) ?? Carbon::today()->format('Y-m-d');
        $doc->claims = $validated['claims'] ?? null;
        $doc->warranty_list = $validated['warranty_list'] ?? null;

        foreach (self::COUNTER_FIELDS as $field) {
            if (Schema::hasColumn($docTable, $field)) {
                $doc->{$field} = isset($validated[$field]) && $validated[$field] !== null
                    ? (int) $validated[$field]
                    : null;
            }
        }

        // Doplnenie náhradných dielov (max. 6 položiek)
        for ($i = 0; $i < 6; $i++) {
            $idx = $i + 1;
            $nameCol = "part{$idx}";
            $ksCol = "part{$idx}_ks";
            if (Schema::hasColumn($docTable, $nameCol)) {
                $doc->{$nameCol} = $parts[$i]['name'] ?? null;
            }
            if (Schema::hasColumn($docTable, $ksCol)) {
                $doc->{$ksCol} = $parts[$i]['ks'] ?? null;
            }
        }

        $now = now();

        DB::transaction(function () use ($doc, $docTable, $now) {
            if (Schema::hasColumn($docTable, 'created') && empty($doc->created)) {
                $doc->created = $now;
            }

            if (Schema::hasColumn($docTable, 'modified') && empty($doc->modified)) {
                $doc->modified = $now;
            }

            if (Schema::hasColumn($docTable, 'ended') && $doc->ended === null) {
                $doc->ended = false;
            }

            if (Schema::hasColumn($docTable, 'sd_number') && empty($doc->sd_number)) {
                if (Schema::hasTable('services_tmpsdnumber')) {
                    $tmpRow = DB::table('services_tmpsdnumber')
                        ->orderByDesc('id')
                        ->lockForUpdate()
                        ->first();

                    if ($tmpRow && isset($tmpRow->tmp_number)) {
                        $nextNumber = (int) $tmpRow->tmp_number + 1;
                        $doc->sd_number = $nextNumber;

                        DB::table('services_tmpsdnumber')
                            ->where('id', $tmpRow->id)
                            ->update([
                                'tmp_number' => $nextNumber,
                                'modified' => $now,
                            ]);
                    } else {
                        $maxSd = (int) ServicesServicedoc::query()->max('sd_number');
                        $doc->sd_number = $maxSd > 0 ? $maxSd + 1 : 201600002;
                    }
                } else {
                    $maxSd = (int) ServicesServicedoc::query()->max('sd_number');
                    $doc->sd_number = $maxSd + 1;
                }
            }
            foreach (["claims", "warranty_list"] as $field) {
                if (!$doc->$field) $doc->$field = false;
                else $doc->$field = true;
            }
            $doc->save();
        });


        // Prepojenie cez M2M tabuľku, ak existuje (napr. services_servicedoc_services)
        if (method_exists($doc, 'services_services')) {
            $doc->services_services()->sync($selectedServiceIds);
        } elseif (Schema::hasTable('services_servicedoc_services')) {
            foreach ($selectedServiceIds as $srvId) {
                DB::table('services_servicedoc_services')->insertOrIgnore([
                    'servicedoc_id' => $doc->id,
                    'service_id' => $srvId,
                ]);
            }
        }

        $message = trans('Servisny list bol vytvoreny.');
/*        $nextUrl = (string) $request->query('next_url', '');

        if ($nextUrl !== '' && str_starts_with($nextUrl, '/')) {
            return redirect($nextUrl)->with('status', $message);
        }*/

        return redirect()
            ->route('service_detail', ['id' => $service->id])
            ->with('status', $message);
    }
}