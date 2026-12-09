<?php

namespace App\Http\Controllers;

use App\Models\DevicesDevice;
use App\Models\DevicesDevicetype;
use App\Models\LocationsLocation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class DeviceController extends Controller
{
    private function canManageDevices($user): bool
    {
        if (!$user) {
            return false;
        }

        return (bool) ($user->is_service ?? false)
            || (bool) ($user->is_superuser ?? false);
    }

    public function create(Request $request, int $id)
    {
        if (!$this->canManageDevices($request->user())) {
            abort(403, trans('Nemate opravnenie na pridanie zariadenia.'));
        }

        $location = LocationsLocation::findOrFail($id);
        $deviceTypes = DevicesDevicetype::query()->orderBy('name')->get();

        $defaultNextUrl = '/prevadzky/detail-prevadzky/' . $location->id;
        $nextUrl = (string) $request->query('next_url', $defaultNextUrl);

        return view('devices.add_device', [
            'location' => $location,
            'device_types' => $deviceTypes,
            'next_url' => $nextUrl,
        ]);
    }

    public function store(Request $request, DevicesDevice $deviceModel, $id)
    {
        if (!$this->canManageDevices($request->user())) {
            abort(403, trans('Nemate opravnenie na pridanie zariadenia.'));
        }

        $deviceTable = $deviceModel->getTable();
        $validated = $request->validate([
            'device_type_id' => ['required', 'integer'],
            'short_name' => ['nullable', 'string', 'max:100'],
            'serial_number' => [
                'nullable',
                'string',
                'max:100',
                Rule::unique($deviceTable, 'serial_number'),
            ],
            'ip' => ['nullable', 'string', 'max:100'],
            'cabinet' => ['nullable', 'string', 'max:100'],
        ], [
            'serial_number.unique' => trans('Zariadenie s tymto seriovym cislom uz existuje.'),
        ]);

        $location = LocationsLocation::findOrFail($id);

        $validated = $request->validate([
            'device_type_id' => ['required', 'integer'],
            'short_name' => ['nullable', 'string', 'max:100'],
            'serial_number' => ['nullable', 'string', 'max:100'],
            'ip' => ['nullable', 'string', 'max:100'],
            'cabinet' => ['nullable', 'string', 'max:100'],
        ]);

        $device = new DevicesDevice();
        $deviceTable = $device->getTable();

        if (Schema::hasColumn($deviceTable, 'location_id')) {
            $device->location_id = $location->id;
        }
        if (Schema::hasColumn($deviceTable, 'device_type_id')) {
            $device->device_type_id = (int) $validated['device_type_id'];
        }
        if (Schema::hasColumn($deviceTable, 'short_name')) {
            $device->short_name = isset($validated['short_name']) && trim($validated['short_name']) !== ''
                ? trim($validated['short_name'])
                : null;
        }
        if (Schema::hasColumn($deviceTable, 'serial_number')) {
            $device->serial_number = isset($validated['serial_number']) && trim($validated['serial_number']) !== ''
                ? trim($validated['serial_number'])
                : null;
        }
        if (Schema::hasColumn($deviceTable, 'ip')) {
            $device->ip = isset($validated['ip']) && trim($validated['ip']) !== ''
                ? trim($validated['ip'])
                : null;
        }
        if (Schema::hasColumn($deviceTable, 'cabinet')) {
            $device->cabinet = isset($validated['cabinet']) && trim($validated['cabinet']) !== ''
                ? trim($validated['cabinet'])
                : null;
        }

        // Ošetrenie NOT NULL stĺpcov z pôvodného modelu Device (ccs_id, deleted, timestamps)
        if (Schema::hasColumn($deviceTable, 'ccs_id') && $device->ccs_id === null) {
            $device->ccs_id = 0;
        }
        if (Schema::hasColumn($deviceTable, 'deleted') && $device->deleted === null) {
            $device->deleted = false;
        }

        $now = now();
        if (Schema::hasColumn($deviceTable, 'created') && empty($device->created)) {
            $device->created = $now;
        }
        if (Schema::hasColumn($deviceTable, 'modified') && empty($device->modified)) {
            $device->modified = $now;
        }

        $device->save();

        if (class_exists(\App\Models\HistoryDevicehistory::class)) {
            $history = new \App\Models\HistoryDevicehistory();
            $historyTable = $history->getTable();

            if (Schema::hasColumn($historyTable, 'device_id')) {
                $history->device_id = $device->id;
            }
            if (Schema::hasColumn($historyTable, 'user_id')) {
                $history->user_id = $request->user()?->id;
            }
            if (Schema::hasColumn($historyTable, 'service_id')) {
                $history->service_id = null;
            }
            if (Schema::hasColumn($historyTable, 'action')) {
                $history->action = 'Vytvorene zariadenie';
            }
            if (Schema::hasColumn($historyTable, 'note')) {
                $history->note = null;
            }
            if (Schema::hasColumn($historyTable, 'ip')) {
                $history->ip = $request->ip();
            }
            if (Schema::hasColumn($historyTable, 'created')) {
                $history->created = $now;
            }
            if (Schema::hasColumn($historyTable, 'modified')) {
                $history->modified = $now;
            }

            $history->save();
        }

        $message = trans('Zariadenie bolo uspesne pridane.');
        /*$defaultNextUrl = '/prevadzky/detail-prevadzky/' . $location->id;
        $nextUrl = (string) $request->query('next_url', $defaultNextUrl);

        if ($nextUrl !== '' && str_starts_with($nextUrl, '/')) {
            return redirect($nextUrl)->with('info', $message);
        }*/

        return redirect()
            ->route('detail_location', ['id' => $location->id])
            ->with('status', $message);
    }

    public function detailModal(int $id)
    {
        $device = DevicesDevice::with([
            'devices_devicetype',
            'history_devicehistories.users_user',
            'history_devicehistories.services_service',
        ])->findOrFail($id);

        $histories = method_exists($device, 'history_devicehistories')
            ? $device->history_devicehistories()->orderByDesc('id')->get()
            : collect();

        return view('devices.device_detail_modal', [
            'device' => $device,
            'histories' => $histories,
        ]);
    }

    public function detail(int $id)
    {
        $device = DevicesDevice::with([
            'locations_location',
            'devices_devicetype',
            'services_services.services_servicestatus',
            'services_services.creator',
            'services_services.assignedUser',
            'history_devicehistories.users_user',
        ])->findOrFail($id);

        $services = method_exists($device, 'services_services')
            ? $device->services_services->sortByDesc('created')
            : collect();

        $histories = method_exists($device, 'history_devicehistories')
            ? $device->history_devicehistories->sortByDesc('created')
            : collect();

        return view('devices.device_detail', [
            'device' => $device,
            'services' => $services,
            'histories' => $histories,
        ]);
    }    

    public function historyModal(Request $request, int $id)
    {
        $device = DevicesDevice::with([
            'devices_devicetype',
            'history_devicehistories.users_user',
            'history_devicehistories.services_service.creator.users_user_groups',
        ])->findOrFail($id);

        $histories = method_exists($device, 'history_devicehistories')
            ? $device->history_devicehistories->sortByDesc('created')
            : collect();

        $user = $request->user();
        if ($user && !($user->is_staff || $user->is_superuser)) {
            $histories = $histories->filter(function ($record) {
                $creator = $record->services_service?->creator;
                if (!$creator || !method_exists($creator, 'users_groups')) {
                    return true;
                }
                return !$creator->users_groups->contains('name', 'IT');
            });
        }

        return view('devices.device_history_modal', [
            'device' => $device,
            'histories' => $histories,
        ]);
    }    

    public function pingModal(Request $request, int $id)
    {
        if (!$this->canManageDevices($request->user())) {
            abort(403, trans('Nemate opravnenie na ping zariadenia.'));
        }

        $device = DevicesDevice::with('devices_devicetype')->findOrFail($id);

        $ip = trim((string) ($device->ip ?? ''));
        $ping = false;
        $warning = '';

        if ($ip === '') {
            $warning = 'Zariadenie nema zadefinovanu IP adresu.';
        } elseif (!filter_var($ip, FILTER_VALIDATE_IP)) {
            $warning = 'Zariadenie nema platnu IP adresu.';
        } else {
            $ping = $this->runPingCheck($ip);
        }

        return view('devices.ping_device_modal', [
            'device' => $device,
            'ping' => $ping,
            'warning' => $warning,
        ]);
    }

    private function runPingCheck(string $ip): bool
    {
        $cmd = ['ping', '-c', '1', '-W', '1', $ip];
        $descriptorspec = [
            0 => ['pipe', 'r'],
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w'],
        ];

        $process = @proc_open($cmd, $descriptorspec, $pipes);
        if (!is_resource($process)) {
            return false;
        }

        foreach ($pipes as $pipe) {
            if (is_resource($pipe)) {
                fclose($pipe);
            }
        }

        $exitCode = proc_close($process);

        return $exitCode === 0;
    }    

    public function edit(Request $request, int $id)
    {
        if (!$this->canManageDevices($request->user())) {
            abort(403, trans('Nemate opravnenie na upravu zariadenia.'));
        }

        $device = DevicesDevice::with([
            'devices_devicetype',
            'locations_location',
        ])->findOrFail($id);

        $deviceTypes = DevicesDevicetype::query()->orderBy('name')->get();
        $locations = LocationsLocation::query()->orderBy('vnt_code')->orderBy('name')->get();

        $defaultNextUrl = '/zariadenia/podrobnosti-o-zariadeni/' . $device->id;
        $nextUrl = (string) $request->query('next_url', $defaultNextUrl);

        return view('devices.edit_device', [
            'device' => $device,
            'device_types' => $deviceTypes,
            'locations' => $locations,
            'next_url' => $nextUrl,
        ]);
    }

    public function update(Request $request, int $id)
    {
        if (!$this->canManageDevices($request->user())) {
            abort(403, trans('Nemate opravnenie na upravu zariadenia.'));
        }

        $device = DevicesDevice::findOrFail($id);
        $deviceTable = $device->getTable();

        $validated = $request->validate([
            'short_name' => ['nullable', 'string', 'max:100'],
            'serial_number' => [
                'nullable',
                'string',
                'max:100',
                Rule::unique($deviceTable, 'serial_number')->ignore($device->id),
            ],
            'device_type_id' => ['required', 'integer'],
            'cabinet' => ['nullable', 'string', 'max:100'],
            'location_id' => ['required', 'integer'],
            'ip' => ['nullable', 'string', 'max:100'],
            'deleted' => ['nullable', 'boolean'],
        ], [
            'serial_number.unique' => trans('Zariadenie s tymto seriovym cislom uz existuje.'),
        ]);

        if (Schema::hasColumn($deviceTable, 'short_name')) {
            $device->short_name = isset($validated['short_name']) && trim($validated['short_name']) !== ''
                ? trim($validated['short_name'])
                : null;
        }
        if (Schema::hasColumn($deviceTable, 'serial_number')) {
            $device->serial_number = isset($validated['serial_number']) && trim($validated['serial_number']) !== ''
                ? trim($validated['serial_number'])
                : null;
        }
        if (Schema::hasColumn($deviceTable, 'device_type_id')) {
            $device->device_type_id = (int) $validated['device_type_id'];
        }
        if (Schema::hasColumn($deviceTable, 'cabinet')) {
            $device->cabinet = isset($validated['cabinet']) && trim($validated['cabinet']) !== ''
                ? trim($validated['cabinet'])
                : null;
        }
        if (Schema::hasColumn($deviceTable, 'location_id')) {
            $device->location_id = (int) $validated['location_id'];
        }
        if (Schema::hasColumn($deviceTable, 'ip')) {
            $device->ip = isset($validated['ip']) && trim($validated['ip']) !== ''
                ? trim($validated['ip'])
                : null;
        }
        if (Schema::hasColumn($deviceTable, 'deleted')) {
            $device->deleted = $request->boolean('deleted');
        }

        $now = now();
        if (Schema::hasColumn($deviceTable, 'modified')) {
            $device->modified = $now;
        }

        $device->save();

        if (class_exists(\App\Models\HistoryDevicehistory::class)) {
            $history = new \App\Models\HistoryDevicehistory();
            $historyTable = $history->getTable();

            if (Schema::hasColumn($historyTable, 'user_id')) {
                $history->user_id = $request->user()?->id;
            }
            if (Schema::hasColumn($historyTable, 'device_id')) {
                $history->device_id = $device->id;
            }
            if (Schema::hasColumn($historyTable, 'service_id')) {
                $history->service_id = null;
            }
            if (Schema::hasColumn($historyTable, 'action')) {
                $history->action = 'Upravene udaje';
            }
            if (Schema::hasColumn($historyTable, 'note')) {
                $history->note = null;
            }
            if (Schema::hasColumn($historyTable, 'ip')) {
                $history->ip = $request->ip();
            }
            if (Schema::hasColumn($historyTable, 'created')) {
                $history->created = $now;
            }
            if (Schema::hasColumn($historyTable, 'modified')) {
                $history->modified = $now;
            }

            $history->save();
        }

        $message = trans('Zmeny boli uspesne ulozene.');
        /*$nextUrl = (string) $request->query('next_url', '');

        if ($nextUrl !== '' && str_starts_with($nextUrl, '/')) {
            return redirect($nextUrl)->with('info', $message);
        }*/

        return redirect()
            ->route('homepage')
            ->with('info', $message);
    }

    public function deleteConfirmModal(Request $request, int $id)
    {
        if (!$this->canManageDevices($request->user())) {
            abort(403, trans('Nemate opravnenie na zmazanie zariadenia.'));
        }

        $device = DevicesDevice::with([
            'locations_location',
            'devices_devicetype',
        ])->findOrFail($id);

        $defaultNextUrl = $device->location_id
            ? '/prevadzky/detail-prevadzky/' . $device->location_id
            : '';
        $nextUrl = (string) $request->query('next_url', $defaultNextUrl);

        return view('devices.delete_device_confirm', [
            'device' => $device,
            'next_url' => $nextUrl,
        ]);
    }

    public function destroy(Request $request, int $id)
    {
        if (!$this->canManageDevices($request->user())) {
            abort(403, trans('Nemate opravnenie na zmazanie zariadenia.'));
        }

        $device = DevicesDevice::findOrFail($id);
        $deviceTable = $device->getTable();
        $now = now();

        if (Schema::hasColumn($deviceTable, 'deleted')) {
            $device->deleted = true;
        }
        if (Schema::hasColumn($deviceTable, 'modified')) {
            $device->modified = $now;
        }

        $device->save();

        if (class_exists(\App\Models\HistoryDevicehistory::class)) {
            $history = new \App\Models\HistoryDevicehistory();
            $historyTable = $history->getTable();

            if (Schema::hasColumn($historyTable, 'user_id')) {
                $history->user_id = $request->user()?->id;
            }
            if (Schema::hasColumn($historyTable, 'device_id')) {
                $history->device_id = $device->id;
            }
            if (Schema::hasColumn($historyTable, 'service_id')) {
                $history->service_id = null;
            }
            if (Schema::hasColumn($historyTable, 'action')) {
                $history->action = 'Zmazane zariadenie';
            }
            if (Schema::hasColumn($historyTable, 'note')) {
                $history->note = null;
            }
            if (Schema::hasColumn($historyTable, 'ip')) {
                $history->ip = $request->ip();
            }
            if (Schema::hasColumn($historyTable, 'created')) {
                $history->created = $now;
            }
            if (Schema::hasColumn($historyTable, 'modified')) {
                $history->modified = $now;
            }

            $history->save();
        }

        $message = trans('Zariadenie bolo uspesne zmazane.');

        return redirect()
            ->route('detail_location', ['id' => $device->location_id])
            ->with('info', $message);
    }
}