<?php

namespace App\Http\Controllers;

use App\Models\ServicesServicedoc;
use App\Services\ServiceDocPdfService;
use Illuminate\Http\Response;
use Illuminate\Http\Request;
use App\Models\LocationsLocation;
use App\Models\UsersGroup;
use App\Models\ServicesService;
use Carbon\Carbon;



class ReportController extends Controller
{
    private function canGetReport()
    {
        $user = auth()->user();
        if (!$user || !$user->is_service || !$user->is_superuser) {
            abort(403, 'Unauthorized action.');
        }
    }

    public function exportSdPdf(int $id, ServiceDocPdfService $pdfService)
    {
        $this->canGetReport();
        $sd = ServicesServicedoc::with('user')->findOrFail($id);

        try {
            $pdfContent = $pdfService->generate($sd);
        } catch (\RuntimeException $e) {
            return redirect()
                ->route('homepage')
                ->with('warning', $e->getMessage());
        }

        $filename = 'servisny_list_' . ($sd->sd_number ?? $sd->id) . '.pdf';

        return new Response($pdfContent, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'private, max-age=0, must-revalidate',
        ]);
    }

    public function nxcsLocations(Request $request)
    {
        $this->canGetReport();
        $locations = LocationsLocation::query()
            ->select([
                'locations_location.id',
                'locations_location.vnt_code',
                'locations_location.financial_code',
                'locations_location.name',
                'locations_location.street',
                'locations_location.city',
                'locations_location.ip',
                'locations_location.connect',
                'locations_location.operator_id',
                'locations_location.location_type_id',
            ])
            ->with([
                'locations_operator:id,name',
                'locations_typelocation:id,name',
            ])
            ->where('locations_location.ended', false)
            ->whereHas('locations_typelocation', function ($q) {
                $q->where('name', 'NXCS');
            })
            ->whereHas('locations_operator', function ($q) {
                $q->where('partner', false);
            })
            ->orderBy('locations_location.vnt_code')
            ->get();

        return view('reports.nxcs_loc_rep', [
            'locations' => $locations,
            'title' => trans('Zoznam NXCS prevadzok'),
        ]);
    }    

    public function ourLocations(Request $request)
    {
        $this->canGetReport();
        $locations = LocationsLocation::query()
            ->select([
                'locations_location.id',
                'locations_location.vnt_code',
                'locations_location.financial_code',
                'locations_location.name',
                'locations_location.street',
                'locations_location.city',
                'locations_location.ip',
                'locations_location.connect',
                'locations_location.operator_id',
            ])
            ->with([
                'locations_operator:id,name',
            ])
            ->where('locations_location.ended', false)
            ->whereHas('locations_operator', function ($q) {
                $q->where('partner', false);
            })
            ->orderBy('locations_location.vnt_code')
            ->get();

        return view('reports.nxcs_loc_rep', [
            'locations' => $locations,
            'title' => trans('Zoznam nasich prevadzok'),
        ]);
    }    

public function serviceExport(Request $request)
    {
        $groups = UsersGroup::query()->orderBy('name')->get();

        $dateFromRaw = (string) $request->input('date_from', '');
        $dateToRaw = (string) $request->input('date_to', '');
        $groupId = $request->input('group', '');

        $rows = [];
        $errors = [];

        if ($request->isMethod('post')) {
            $validated = $request->validate([
                'date_from' => ['required', 'date'],
                'date_to' => ['required', 'date'],
                'group' => ['required'],
            ]);

            $start = Carbon::parse($validated['date_from'])->startOfDay();
            $end = Carbon::parse($validated['date_to'])->startOfDay();

            if ($end->lte($start)) {
                $errors[] = trans('Datum "Do" musi byt vacsie ako datum "Od".');
            }

            $selectedGroup = UsersGroup::query()->find($validated['group']);
            if (!$selectedGroup) {
                $errors[] = trans('Vybrana skupina neexistuje.');
            }

            if (empty($errors) && $selectedGroup) {
                $userIds = method_exists($selectedGroup, 'users_group_users')
                    ? $selectedGroup->users_group_users()->pluck('user_id')->filter()->all()
                    : [];

                $query = ServicesService::query()
                    ->with([
                        'devices_device.devices_devicetype',
                        'devices_device.locations_location.locations_operator',
                        'locations_location.locations_operator',
                        'assignedUser',
                        'creator',
                    ])
                    ->where('created', '>=', $start)
                    ->where('created', '<', $end);

                if (!empty($userIds)) {
                    $query->where(function ($q) use ($userIds) {
                        $q->whereIn('user_id', $userIds)
                            ->orWhereIn('creator_id', $userIds);
                    });
                } else {
                    $query->whereRaw('1 = 0');
                }

                $services = $query->orderBy('id')->get();

                $weekdaysSk = [
                    0 => 'nedela',
                    1 => 'pondelok',
                    2 => 'utorok',
                    3 => 'streda',
                    4 => 'stvrtok',
                    5 => 'piatok',
                    6 => 'sobota',
                ];

                $hotlineHours = [0, 1, 2, 3, 4, 5, 6, 7, 17, 18, 19, 20, 21, 22, 23];

                foreach ($services as $service) {
                    $created = $service->created ? Carbon::parse($service->created) : null;
                    $weekday = $created ? ($weekdaysSk[$created->dayOfWeek] ?? '') : '';
                    $isHotline = $created ? in_array((int) $created->format('G'), $hotlineHours, true) : false;

                    $location = $service->locations_location
                        ?? $service->devices_device?->locations_location;

                    $rows[] = [
                        'created' => $created ? $created->format('Y-m-d H:i') : '',
                        'weekday' => $weekday,
                        'location' => $location,
                        'device' => $service->devices_device,
                        'creator' => $service->creator,
                        'user' => $service->assignedUser,
                        'note' => $service->note,
                        'duration' => $service->duration,
                        'hotline' => $isHotline,
                    ];
                }
            }
        }

        return view('reports.service_export', [
            'groups' => $groups,
            'services' => $rows,
            'date_from' => $dateFromRaw,
            'date_to' => $dateToRaw,
            'selected_group' => $groupId,
            'errors_custom' => $errors,
        ]);
    }    
}