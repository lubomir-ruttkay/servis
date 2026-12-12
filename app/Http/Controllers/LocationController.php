<?php

namespace App\Http\Controllers;

use App\Models\LocationsLocation;
use App\Models\LocationsTypelocation;
use App\Models\LocationsRegion;
use App\Models\LocationsServicezone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class LocationController extends Controller
{
    private function canManageLocation($user): bool
    {
        if (!$user) {
            return false;
        }

        return (bool) ($user->is_service ?? false)
            || (bool) ($user->is_superuser ?? false);
    }
    public function index(string $operator = 'All')
    {
        $query = LocationsLocation::query()
            ->where('ended', false)
            ->with(['locations_typelocation', 'locations_operator'])
            ->orderBy('vnt_code');

        if ($operator !== 'All') {
            $query->whereHas('locations_operator', function ($q) use ($operator) {
                $q->where('name', $operator);
            });
        }

        return view('locations.locations_list', [
            'locations' => $query->get(),
            'currentOperator' => $operator,
        ]);
    }

    public function detail(int $id)
    {
        $location = LocationsLocation::with([
            'locations_typelocation',
            'locations_operator',
            'locations_region',
            'devices_devices' => fn ($q) => $q->where('deleted', false),
            'devices_devices.devices_devicetype',
            'devices_devices.services_services' => fn ($q) => $q->where('ended', false),
        ])->findOrFail($id);

        $services = $location->services_services()
            ->with(['devices_device.devices_devicetype', 'services_servicestatus'])
            ->orderByDesc('created')
            ->limit(25)
            ->get();

        return view('locations.location_detail', [
            'location' => $location,
            'services' => $services,
        ]);
    }

    public function detailModal(int $id)
    {
        $location = LocationsLocation::with([
            'locations_region',
            'locations_operator',
            'locations_typelocation',
        ])->findOrFail($id);

        return view('locations.location_history_modal', [
            'location' => $location,
        ]);
    }

    public function edit(Request $request, int $id)
    {
        if (!$this->canManageLocation($request->user())) {
            return abort(401);
        }
        $location = LocationsLocation::findOrFail($id);

        return view('locations.location_edit', [
            'location' => $location,
            'location_types' => LocationsTypelocation::query()->orderBy('name')->get(),
            'regions' => LocationsRegion::query()->orderBy('name')->get(),
            'service_zones' => LocationsServicezone::query()->orderBy('name')->get(),
            'next_url' => (string) $request->query('next_url', ''),
        ]);
    }

    public function update(Request $request, int $id)
    {
        if (!$this->canManageLocation($request->user())) {
            return abort(401);
        }

        $location = LocationsLocation::findOrFail($id);

        $validated = $request->validate([
            'location_type_id' => ['nullable', 'integer'],
            'ip' => ['nullable', 'string', 'max:100'],
            'ended' => ['nullable', 'boolean'],
            'vnt_code' => ['required', 'integer'],
            'financial_code' => ['nullable', 'string', 'max:100'],
            'electron_id' => ['required', 'integer'],
            'cr_id' => ['required', 'integer'],

            'name' => ['required', 'string', 'max:100'],
            'street' => ['nullable', 'string', 'max:100'],
            'city' => ['nullable', 'string', 'max:100'],
            'region_id' => ['nullable', 'integer'],
            'service_zone_id' => ['nullable', 'integer'],
            'lat' => ['nullable', 'numeric'],
            'lng' => ['nullable', 'numeric'],

            'pos' => ['nullable', 'boolean'],
            'contact' => ['nullable', 'string', 'max:100'],
            'opening_hours' => ['nullable', 'string', 'max:200'],
        ]);

        $location->location_type_id = $validated['location_type_id'] ?? null;
        $location->ip = isset($validated['ip']) && trim($validated['ip']) !== '' ? trim($validated['ip']) : null;
        $location->ended = $request->boolean('ended');
        $location->vnt_code = (int) $validated['vnt_code'];
        $location->financial_code = isset($validated['financial_code']) && trim($validated['financial_code']) !== ''
            ? trim($validated['financial_code'])
            : null;
        $location->electron_id = (int) $validated['electron_id'];
        $location->cr_id = (int) $validated['cr_id'];

        $location->name = trim($validated['name']);
        $location->street = isset($validated['street']) && trim($validated['street']) !== '' ? trim($validated['street']) : null;
        $location->city = isset($validated['city']) && trim($validated['city']) !== '' ? trim($validated['city']) : null;
        $location->region_id = $validated['region_id'] ?? null;
        $location->service_zone_id = $validated['service_zone_id'] ?? null;
        $location->lat = isset($validated['lat']) && $validated['lat'] !== '' ? (float) $validated['lat'] : null;
        $location->lng = isset($validated['lng']) && $validated['lng'] !== '' ? (float) $validated['lng'] : null;

        $location->pos = $request->boolean('pos');
        $location->contact = isset($validated['contact']) && trim($validated['contact']) !== ''
            ? trim($validated['contact'])
            : null;
        $location->opening_hours = isset($validated['opening_hours']) && trim($validated['opening_hours']) !== ''
            ? trim($validated['opening_hours'])
            : null;

        $location->save();

        if (class_exists(\App\Models\HistoryLocationhistory::class)) {
            $history = new \App\Models\HistoryLocationhistory();
            $history->location_id = $location->id;
            $history->user_id = $request->user()?->id;
            $history->action = 'Upravene udaje';
            $history->ip = $request->ip();

            if (Schema::hasColumn($history->getTable(), 'note')) {
                $history->note = null;
            }
            if (Schema::hasColumn($history->getTable(), 'created')) {
                $history->created = now();
            }

            $history->save();
        }

        $message = trans('Zmeny boli uspesne ulozene.');
        /*$nextUrl = (string) $request->query('next_url', '');

        if ($nextUrl !== '' && str_starts_with($nextUrl, '/')) {
            return redirect($nextUrl)->with('status', $message);
        }*/

        return redirect()
            ->route('detail_location', ['id' => $location->id])
            ->with('status', $message);
    }    
}