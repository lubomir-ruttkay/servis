<?php

namespace App\Http\Controllers;

use App\Models\DevicesDevice;
use App\Models\LocationsLocation;
use App\Models\ServicesService;
use App\Models\UsersGroup;
use App\Models\ServicesRepairpart;
use App\Models\ServicesServicestatus;
use App\Models\DevicesDevicetype;
use App\Models\LocationsOperator;
use App\Models\HistoryServicehistory;

use Illuminate\Http\Request;
use Schema;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', '');
        $group = $request->query('group', '');
        $deviceType = $request->query('devicetype', '');
        $location = $request->query('location', '');
        $operator = $request->query('operator', '');

        $query = ServicesService::query()
            ->with([
                'devices_device.devices_devicetype',
                'locations_location.locations_operator',
                'services_servicestatus',
                'assignedUser',
                'users_group',
            ]);

        if ($status === 'unfinished') {
            $query->where('ended', false);
        } elseif (!empty($status)) {
            $query->whereHas('services_servicestatus', function ($q) use ($status) {
                $q->where('name', $status);
            });
        }

        if (!empty($group)) {
            if ($group === 'Nezaradene') {
                $query->whereNull('group_id');
            } else {
                $query->whereHas('users_group', function ($q) use ($group) {
                    $q->where('name', $group);
                });
            }
        }

        if (!empty($deviceType)) {
            $query->whereHas('devices_device', function ($q) use ($deviceType) {
                $q->where('device_type_id', (int) $deviceType);
            });
        }

        if (!empty($location)) {
            $query->where('location_id', (int) $location);
        }

        if (!empty($operator)) {
            $query->whereHas('locations_location.locations_operator', function ($q) use ($operator) {
                $q->where('id', (int) $operator);
            });
        }

        // Limit na posledných 500 záznamov, aby sa pri veľkej tabuľke nevyčerpala RAM
        $serviceColumns = [
            'services_service.id',
            'services_service.created',
            'services_service.device_id',
            'services_service.location_id',
            'services_service.contact',
            'services_service.note',
            'services_service.service_status_id',
            'services_service.user_id',
            'services_service.hotline',
            'services_service.ended',
            'services_service.group_id',
        ];
        $services = $query->orderByDesc('created')->limit(500)->get($serviceColumns);
        return view('services.services_list', [
            'services' => $services,
            'k_status' => $status,
            'k_group' => $group,
            'k_devicetype' => $deviceType,
            'k_location' => $location,
            'k_operator' => $operator,
            'groups' => UsersGroup::orderBy('name')->get(["name"]),
            'locations' => LocationsLocation::where('ended', false)->orderBy('vnt_code')->get(['id', 'vnt_code', 'name', 'city']),
            'devicetypes' => DevicesDevicetype::query()->orderBy('name')->get(['id', 'name']),
            'operators' => LocationsOperator::orderBy('name')->get(['id', 'name'])
        ]);
    }

    public function detail(Request $request, int $id)
    {
        $user = $request->user();

        $service = ServicesService::with([
            'devices_device.devices_devicetype',
            'locations_location.locations_operator',
            'services_servicestatus',
            'assignedUser',
            'creator',
            'users_group',
            'services_repairparts',
            'docs',
            'history_servicehistories.users_user',
        ])->findOrFail($id);

        $histories = ($user->is_staff || $user->is_superuser)
            ? $service->history_servicehistories->sortByDesc('created')
            : $service->getLowUsersHistories();

        return view('services.service_detail', [
            'service' => $service,
            'histories' => $histories,
            'next_url' => $request->query('next_url', ''),
        ]);
    }

    public function detailModal(Request $request, int $id)
    {
        $user = $request->user();

        $service = ServicesService::with([
            'devices_device.devices_devicetype',
            'locations_location.locations_operator',
            'services_servicestatus',
            'assignedUser',
            'creator',
            'users_group',
            'services_repairparts',
            'docs',
            'history_servicehistories.users_user',
        ])->findOrFail($id);

        $histories = ($user->is_staff || $user->is_superuser)
            ? $service->history_servicehistories->sortByDesc('created')
            : $service->getLowUsersHistories();

        return view('services.service_detail_modal', [
            'service' => $service,
            'histories' => $histories,
            'next_url' => $request->query('next_url', ''),
        ]);
    }

    public function partsJson(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $query = ServicesRepairpart::query()
            ->select('name')
            ->distinct()
            ->whereNotNull('name')
            ->where('name', '!=', '');

        if ($q !== '') {
            $query->where('name', 'ilike', '%' . $q . '%');
        }

        $names = $query->orderBy('name')->limit(50)->pluck('name');

        return response()->json(
            $names->map(fn ($name) => ['name' => $name])->values()
        );
    }    

    public function addInfoForm(Request $request, int $id)
    {
        $service = ServicesService::with([
            'devices_device.devices_devicetype',
            'locations_location',
            'services_servicestatus',
        ])->findOrFail($id);

        $nextUrl = (string) $request->query('next_url', '');

        return view('services.add_service_info', [
            'service' => $service,
            'next_url' => $nextUrl,
        ]);
    }

    public function storeInfo(Request $request, int $id)
    {
        if (!$this->canManageService($request->user())) {
            return abort(401);
        }

        $service = ServicesService::findOrFail($id);

        $validated = $request->validate([
            'note' => ['required', 'string', 'max:2000'],
            'duration' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'hotline' => ['nullable', 'boolean'],
        ]);

        $addedNote = trim($validated['note']);
        $duration = isset($validated['duration']) && $validated['duration'] !== null
            ? (int) $validated['duration']
            : null;
        $isHotline = $request->boolean('hotline');

        if ($duration !== null) {
            $service->duration = ((int) ($service->duration ?? 0)) + $duration;
        }

        if ($addedNote !== '') {
            $service->note = !empty($service->note)
                ? $service->note . "\n" . $addedNote
                : $addedNote;
        }

        $service->save();

        if (class_exists(\App\Models\HistoryServicehistory::class)) {
            $history = new \App\Models\HistoryServicehistory();
            $history->service_id = $service->id;
            $history->user_id = $request->user()?->id;
            $history->action = $isHotline ? 'Hotline' : 'Doplnenie informácií';
            $history->ip = $request->ip();
            $history->note = $addedNote . ($duration !== null ? " (+{$duration} min)" : '');
            $history->created = now();

            if (\Illuminate\Support\Facades\Schema::hasColumn($history->getTable(), 'hotline')) {
                $history->hotline = $isHotline;
            }

            $history->save();
        }

        $message = trans('Informacie k servisu uspesne pridane.');
        /*$nextUrl = (string) $request->query('next_url', '');

        if ($nextUrl !== '' && str_starts_with($nextUrl, '/')) {
            return redirect($nextUrl)->with('status', $message);
        }*/

        return redirect()
            ->route('service_detail', ['id' => $service->id])
            ->with('status', $message);
    }

    public function endServiceForm(Request $request, int $id)
    {
        $service = ServicesService::with([
            'devices_device.devices_devicetype',
            'locations_location',
            'services_servicestatus',
        ])->findOrFail($id);

        $nextUrl = (string) $request->query('next_url', '');

        return view('services.end_service', [
            'service' => $service,
            'next_url' => $nextUrl,
        ]);
    }

    public function endServiceStore(Request $request, int $id)
    {
        $service = ServicesService::findOrFail($id);

        if (!$this->canManageService($request->user())) {
            abort(403);
        }

        $validated = $request->validate([
            'duration' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'note' => ['nullable', 'string', 'max:2000'],
            'hotline' => ['nullable', 'boolean'],
        ]);

        $addedNote = trim((string) ($validated['note'] ?? ''));
        $duration = isset($validated['duration']) && $validated['duration'] !== null
            ? (int) $validated['duration']
            : null;
        $isHotline = $request->boolean('hotline');

        if ($duration !== null) {
            $service->duration = ((int) ($service->duration ?? 0)) + $duration;
        }

        if ($addedNote !== '') {
            $service->note = !empty($service->note)
                ? $service->note . "\n" . $addedNote
                : $addedNote;
        }

        $finishedStatusId = ServicesServicestatus::query()
            ->where('ended', true)
            ->orderBy('id')
            ->value('id');

        if ($finishedStatusId !== null) {
            $service->service_status_id = (int) $finishedStatusId;
        }

        $service->hotline = $isHotline;
        $service->ended = true;
        $service->save();

        if (class_exists(\App\Models\HistoryServicehistory::class)) {
            $history = new \App\Models\HistoryServicehistory();
            $history->service_id = $service->id;
            $history->user_id = $request->user()?->id;
            $history->action = $isHotline ? 'Ukončenie servisu (Hotline)' : 'Ukončenie servisu';
            $history->ip = $request->ip();
            $history->note = $addedNote . ($duration !== null ? ($addedNote !== '' ? " (+{$duration} min)" : "+{$duration} min") : '');
            $history->created = now();

            if (\Illuminate\Support\Facades\Schema::hasColumn($history->getTable(), 'hotline')) {
                $history->hotline = $isHotline;
            }

            $history->save();
        }

        $message = trans('Servis bol uspesne ukonceny.');
        /*$nextUrl = (string) $request->query('next_url', '');

        if ($nextUrl !== '' && str_starts_with($nextUrl, '/')) {
            return redirect($nextUrl)->with('status', $message);
        }*/

        return redirect()
            ->route('service_detail', ['id' => $service->id])
            ->with('status', $message);
    }

    public function takeService(Request $request, int $id)
    {
        if (!$this->canManageService($request->user())) {
            abort(403);
        }

        $service = ServicesService::with('devices_device')->findOrFail($id);

        // Nájdenie stavu prebratého servisu podľa tvojich dát v services_servicestatus
        // (uprav názov stĺpca/slugu/názvu podľa toho, ako to máš v tabuľke)
        $takedStatus = \Illuminate\Support\Facades\Schema::hasTable('services_servicestatus')
            ? \Illuminate\Support\Facades\DB::table('services_servicestatus')
                ->where(function ($q) {
                    $q->whereRaw('LOWER(name) LIKE ?', ['%prebrat%'])
                    ->orWhereRaw('LOWER(name) LIKE ?', ['%taked%']);
                })
                ->value('id')
            : null;

        if ($takedStatus !== null) {
            if (\Illuminate\Support\Facades\Schema::hasColumn($service->getTable(), 'service_status_id')) {
                $service->service_status_id = $takedStatus;
            } elseif (\Illuminate\Support\Facades\Schema::hasColumn($service->getTable(), 'status_id')) {
                $service->status_id = $takedStatus;
            }
        }

        if (\Illuminate\Support\Facades\Schema::hasColumn($service->getTable(), 'user_id')) {
            $service->user_id = $request->user()?->id;
        }

        $service->save();

        if (class_exists(\App\Models\HistoryServicehistory::class)) {
            $history = new \App\Models\HistoryServicehistory();
            $history->service_id = $service->id;
            $history->user_id = $request->user()?->id;
            $history->action = 'Prebraty servis';
            $history->ip = $request->ip();
            $history->note = '';
            $history->created = now();
            $history->save();
        }

        $message = trans('Prebrali ste servis.');
        /*$nextUrl = (string) $request->query('next_url', '');

        if ($nextUrl !== '' && str_starts_with($nextUrl, '/')) {
            return redirect($nextUrl)->with('info', $message);
        }*/

        if ($service->device_id) {
            return redirect()
                ->route('device_detail', ['id' => $service->device_id])
                ->with('status', $message);
        }

        return redirect()
            ->route('service_detail', ['id' => $service->id])
            ->with('status', $message);
    }    

    public function addRepairPart(Request $request, int $id)
    {
        if (!$this->canManageService($request->user())) {
            return abort(401);
        }

        $service = ServicesService::findOrFail($id);

        $ksRaw = $request->input('ks');
        if ($ksRaw === null || $ksRaw === '' || (int) $ksRaw <= 0) {
            return redirect()
                ->route('service_detail', ['id' => $service->id])
                ->withInput()
                ->with('warning', trans('Nezadali ste pocet kusov!'))
                ->withErrors(['ks' => trans('Nezadali ste pocet kusov!')]);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'ks' => ['required', 'integer', 'min:1'],
        ]);

        $partName = trim($validated['name']);
        $ks = (int) $validated['ks'];

        $part = new \App\Models\ServicesRepairpart();
        $partTable = $part->getTable();

        if (\Illuminate\Support\Facades\Schema::hasColumn($partTable, 'service_id')) {
            $part->service_id = $service->id;
        }
        $part->name = $partName;
        $part->ks = $ks;
        $part->save();

        if (class_exists(\App\Models\HistoryServicehistory::class)) {
            $history = new \App\Models\HistoryServicehistory();
            $history->service_id = $service->id;
            $history->user_id = $request->user()?->id;
            $history->action = 'Pridany nahradny diel.';
            $history->ip = $request->ip();
            $history->note = "{$partName} {$ks}ks";

            if (\Illuminate\Support\Facades\Schema::hasColumn($history->getTable(), 'created')) {
                $history->created = now();
            }

            $history->save();
        }

        return redirect()
            ->route('service_detail', ['id' => $service->id])
            ->with('status', trans('Nahradny diel bol pridany.'));
    }    

    private function canManageService($user): bool
    {
        if (!$user) {
            return false;
        }

        return (bool) ($user->is_service ?? false)
            || (bool) ($user->is_superuser ?? false);
    }

    private function formatUserLabel($user): string
    {
        if (!$user) {
            return '';
        }

        $fullName = trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? ''));
        if ($fullName !== '') {
            return $fullName;
        }

        return (string) ($user->name ?? $user->username ?? '');
    }

    public function create(Request $request, int $id)
    {
        if (!$this->canManageService($request->user())) {
            return abort(401);
        }

        $device = DevicesDevice::with([
            'locations_location',
            'devices_devicetype',
        ])->findOrFail($id);

        $user = $request->user();
        $defaultNextUrl = $device->location_id
            ? '/prevadzky/detail-prevadzky/' . $device->location_id
            : '';

        return view('services.add_service', [
            'device' => $device,
            'default_contact' => $this->formatUserLabel($user),
            'default_duration' => 15,
            'can_end_service' => $this->canManageService($user),
            'next_url' => (string) $request->query('next_url', $defaultNextUrl),
        ]);
    }

    public function store(Request $request, int $id)
    {
        $device = DevicesDevice::with('locations_location')->findOrFail($id);
        $user = $request->user();
        $canEnd = $this->canManageService($user);
        if (!$canEnd) {
            return abort(401);
        }
        
        $validated = $request->validate([
            'contact' => ['required', 'string', 'max:100'],
            'note' => ['nullable', 'string'],
            'duration' => ['required', 'integer', 'min:0'],
            'hotline' => ['nullable', 'boolean'],
        ]);

        // Ak používateľ stlačil "Zapisat a ukoncit servis" a má na to oprávnenie
        $end = $canEnd && $request->has('end');

        // Nájdenie príslušného statusu (finish vs. new) v tabuľke services_servicestatus
        if ($end) {
            $status = ServicesServicestatus::query()
                ->where('ended', true)
                ->orderBy('id')
                ->first();
            $action = 'Vytvoreny a ukonceny servis.';
        } else {
            $status = ServicesServicestatus::query()
                ->where('ended', false)
                ->orderBy('id')
                ->first();
            $action = 'Vytvoreny servis';
        }

        if (!$status) {
            $status = ServicesServicestatus::query()->orderBy('id')->firstOrFail();
        }

        $now = now();
        $ip = $request->ip();

        $service = new ServicesService();
        $serviceTable = $service->getTable();

        $service->service_status_id = $status->id;
        $service->creator_id = $user?->id;
        $service->user_id = $user?->id;
        $service->device_id = $device->id;
        $service->serial_number = $device->serial_number;
        $service->location_id = $device->location_id;
        $service->contact = trim($validated['contact']);
        $service->note = isset($validated['note']) && trim($validated['note']) !== ''
            ? trim($validated['note'])
            : null;
        $service->duration = $canEnd ? (int) $validated['duration'] : 15;
        $service->hotline = $request->boolean('hotline');
        $service->ended = $end;
        $service->ip = $ip;

        if (Schema::hasColumn($serviceTable, 'created') && empty($service->created)) {
            $service->created = $now;
        }
        if (Schema::hasColumn($serviceTable, 'modified') && empty($service->modified)) {
            $service->modified = $now;
        }

        $service->save();

        // Zápis do histórie zariadenia (device.write_to_history)
        if (class_exists(\App\Models\HistoryDevicehistory::class)) {
            $devHistory = new \App\Models\HistoryDevicehistory();
            $devHistoryTable = $devHistory->getTable();

            if (Schema::hasColumn($devHistoryTable, 'user_id')) {
                $devHistory->user_id = $user?->id;
            }
            if (Schema::hasColumn($devHistoryTable, 'device_id')) {
                $devHistory->device_id = $device->id;
            }
            if (Schema::hasColumn($devHistoryTable, 'service_id')) {
                $devHistory->service_id = $service->id;
            }
            if (Schema::hasColumn($devHistoryTable, 'action')) {
                $devHistory->action = $action;
            }
            if (Schema::hasColumn($devHistoryTable, 'note')) {
                $devHistory->note = null;
            }
            if (Schema::hasColumn($devHistoryTable, 'ip')) {
                $devHistory->ip = $ip;
            }
            if (Schema::hasColumn($devHistoryTable, 'created')) {
                $devHistory->created = $now;
            }
            if (Schema::hasColumn($devHistoryTable, 'modified')) {
                $devHistory->modified = $now;
            }

            $devHistory->save();
        }

        // Zápis do histórie servisu (instance.write_to_history)
        if (class_exists(\App\Models\HistoryServicehistory::class)) {
            $srvHistory = new \App\Models\HistoryServicehistory();
            $srvHistoryTable = $srvHistory->getTable();

            if (Schema::hasColumn($srvHistoryTable, 'user_id')) {
                $srvHistory->user_id = $user?->id;
            }
            if (Schema::hasColumn($srvHistoryTable, 'service_id')) {
                $srvHistory->service_id = $service->id;
            }
            if (Schema::hasColumn($srvHistoryTable, 'action')) {
                $srvHistory->action = $action;
            }
            if (Schema::hasColumn($srvHistoryTable, 'note')) {
                $srvHistory->note = null;
            }
            if (Schema::hasColumn($srvHistoryTable, 'ip')) {
                $srvHistory->ip = $ip;
            }
            if (Schema::hasColumn($srvHistoryTable, 'created')) {
                $srvHistory->created = $now;
            }
            if (Schema::hasColumn($srvHistoryTable, 'modified')) {
                $srvHistory->modified = $now;
            }

            $srvHistory->save();
        }

        $message = trans('Servis bol pridany.');
        /*$nextUrl = (string) $request->query('next_url', '');

        if ($nextUrl !== '' && str_starts_with($nextUrl, '/')) {
            return redirect($nextUrl)->with('status', $message);
        }*/

        return redirect()
            ->route('homepage')
            ->with('status', $message);
    }

    public function leaveService(Request $request, int $id)
    {
        if (!$this->canManageService($request->user())) {
            abort(403);
        }

        $service = ServicesService::with('devices_device')->findOrFail($id);

        $newStatusId = ServicesServicestatus::query()
            ->where('name', 'new')
            ->value('id');

        if ($newStatusId === null) {
            $newStatusId = ServicesServicestatus::query()
                ->where('ended', false)
                ->where(function ($q) {
                    $q->whereNull('name')
                        ->orWhereRaw('LOWER(name) NOT IN (?, ?)', ['taked', 'prebraty']);
                })
                ->orderBy('id')
                ->value('id');
        }

        if ($newStatusId !== null) {
            $service->service_status_id = (int) $newStatusId;
        }

        $service->user_id = $service->creator_id;

        if (\Illuminate\Support\Facades\Schema::hasColumn($service->getTable(), 'modified')) {
            $service->modified = now();
        }

        $service->save();

        if (class_exists(\App\Models\HistoryServicehistory::class)) {
            $history = new \App\Models\HistoryServicehistory();
            $historyTable = $history->getTable();

            if (\Illuminate\Support\Facades\Schema::hasColumn($historyTable, 'service_id')) {
                $history->service_id = $service->id;
            }
            if (\Illuminate\Support\Facades\Schema::hasColumn($historyTable, 'user_id')) {
                $history->user_id = $request->user()?->id;
            }
            if (\Illuminate\Support\Facades\Schema::hasColumn($historyTable, 'action')) {
                $history->action = 'Opusteny servis';
            }
            if (\Illuminate\Support\Facades\Schema::hasColumn($historyTable, 'note')) {
                $history->note = '';
            }
            if (\Illuminate\Support\Facades\Schema::hasColumn($historyTable, 'ip')) {
                $history->ip = $request->ip();
            }
            if (\Illuminate\Support\Facades\Schema::hasColumn($historyTable, 'created')) {
                $history->created = now();
            }
            if (\Illuminate\Support\Facades\Schema::hasColumn($historyTable, 'modified')) {
                $history->modified = now();
            }

            $history->save();
        }

        $message = trans('Opustili ste servis.');
        /*$nextUrl = (string) $request->query('next_url', '');

        if ($nextUrl !== '' && str_starts_with($nextUrl, '/')) {
            return redirect($nextUrl)->with('info', $message);
        }*/

        if ($service->device_id) {
            return redirect()
                ->route('device_detail', ['id' => $service->device_id])
                ->with('info', $message);
        }

        return redirect()
            ->route('service_detail', ['id' => $service->id])
            ->with('info', $message);
    }

    public function changeGrou2p(Request $request, int $id, string $groupName)
    {
        if (!$this->canManageService($request->user())) {
            return abort(401);
        }
        $service = ServicesService::with('users_group')->findOrFail($id);
        $cleanGroupName = trim($groupName);

/*        $allowedGroups = ['Nezaradene', 'IT', 'Technici', 'IO', 'Kamery', 'ATM'];
        if (!in_array($cleanGroupName, $allowedGroups, true)) {
            abort(400, 'Neplatna skupina.');
        }*/

        if ($cleanGroupName === 'Nezaradene') {
            $service->group_id = null;
            $label = 'Nezaradene';
        } else {
            $group = UsersGroup::query()
                ->where('name', $cleanGroupName)
                ->first();

            if (!$group) {
                return redirect()
                    ->route('services_list')
                    ->with('warning', trans('Skupina :group nebola najdena.', ['group' => $cleanGroupName]));
            }

            $service->group_id = $group->id;
            $label = $group->name;
        }

        if (Schema::hasColumn($service->getTable(), 'modified')) {
            $service->modified = now();
        }

        $service->save();

        if (class_exists(\App\Models\HistoryServicehistory::class)) {
            $history = new \App\Models\HistoryServicehistory();
            $historyTable = $history->getTable();

            if (Schema::hasColumn($historyTable, 'service_id')) {
                $history->service_id = $service->id;
            }
            if (Schema::hasColumn($historyTable, 'user_id')) {
                $history->user_id = $request->user()?->id;
            }
            if (Schema::hasColumn($historyTable, 'action')) {
                $history->action = 'Zmena skupiny';
            }
            if (Schema::hasColumn($historyTable, 'note')) {
                $history->note = "Skupina: {$label}";
            }
            if (Schema::hasColumn($historyTable, 'ip')) {
                $history->ip = $request->ip();
            }
            if (Schema::hasColumn($historyTable, 'created')) {
                $history->created = now();
            }
            if (Schema::hasColumn($historyTable, 'modified')) {
                $history->modified = now();
            }

            $history->save();
        }

        $message = trans('Skupina servisu bola zmenena na :group.', ['group' => $label]);

        return redirect()
            ->route('services_list')
            ->with('status', $message);
    }    

    public function changeGroup(Request $request, HistoryServicehistory $history, int $id, string $groupName)
    {
        if (!$this->canManageService($request->user())) {
            abort(403);
        }
        $service = ServicesService::with('users_group')->findOrFail($id);
        $cleanGroupName = trim($groupName);

        if ($cleanGroupName === 'Nezaradene') {
            $service->group_id = null;
            $label = 'Nezaradene';
            $hasGroup = false;
        } else {
            $group = UsersGroup::query()
                ->where('name', $cleanGroupName)
                ->first();

            if (!$group) {
                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json([
                        'ok' => false,
                        'message' => trans('Skupina :group nebola najdena.', ['group' => $cleanGroupName]),
                    ], 404);
                }

                return redirect()
                    ->route('services_list')
                    ->with('warning', trans('Skupina :group nebola najdena.', ['group' => $cleanGroupName]));
            }

            $service->group_id = $group->id;
            $label = $group->name;
            $hasGroup = true;
        }

        if (Schema::hasColumn($service->getTable(), 'modified')) {
            $service->modified = now();
        }

        $service->save();

        $historyTable = $history->getTable();

        if (Schema::hasColumn($historyTable, 'service_id')) {
            $history->service_id = $service->id;
        }
        if (Schema::hasColumn($historyTable, 'user_id')) {
            $history->user_id = $request->user()?->id;
        }
        if (Schema::hasColumn($historyTable, 'action')) {
            $history->action = 'Zmena skupiny';
        }
        if (Schema::hasColumn($historyTable, 'note')) {
            $history->note = "Skupina: {$label}";
        }
        if (Schema::hasColumn($historyTable, 'ip')) {
            $history->ip = $request->ip();
        }
        if (Schema::hasColumn($historyTable, 'created')) {
            $history->created = now();
        }
        if (Schema::hasColumn($historyTable, 'modified')) {
            $history->modified = now();
        }

        $history->save();

        $message = trans('Skupina servisu bola zmenena na :group.', ['group' => $label]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'ok' => true,
                'service_id' => $service->id,
                'group_name' => $label,
                'has_group' => $hasGroup,
                'message' => $message,
            ]);
        }

        return redirect()
            ->route('services_list')
            ->with('status', $message);
    }    
}    
