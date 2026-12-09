<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomepageController extends Controller
{
    public function index()
    {
        // Get the authenticated user
        $user = Auth::user();

        if ($user->is_superuser || $user->is_staff) {
            return view('homepage', [
                'user' => $user,
                'activeServices' => $user->getMyActiveServices(),
                'endedServices' => $user->getMyEndedServices(),
                'docs' => $user->docs()->get(),
            ]);
        }

        $locations = $user->locations()
            ->where('ended', false)
            ->with([
                'devices_devices' => fn ($q) => $q->where('deleted', false),
                'devices_devices.devices_devicetype',
                'devices_devices.services_services' => fn ($q) => $q->where('ended', false),
                'services_services' => fn ($q) => $q->where('ended', false)->orderByDesc('created'),
                'services_services.devices_device.devices_devicetype',
                'services_services.services_servicestatus',
            ])
            ->get();    

        return view('homepage', [
            'user' => $user,
            'locations' => $locations,
        ]);
    }
}