<?php

namespace App\Http\Controllers;

use App\Models\MonitoringMonitoringrecord;
use Illuminate\Http\Request;

class MonitoringController extends Controller
{
    public function nxcsMonitor(Request $request)
    {
        $user = $request->user();
        if (!($user->is_superuser || $user->is_staff)) {
            return redirect()->route('homepage');
        }

        $records = MonitoringMonitoringrecord::query()
            ->with(['location.locations_operator'])
            ->orderByDesc('modified')
            ->get();

        return view('monitoring.nxcs_monitor', [
            'records' => $records,
        ]);
    }
}