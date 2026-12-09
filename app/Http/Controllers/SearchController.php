<?php

namespace App\Http\Controllers;

use App\Models\DevicesDevice;
use App\Models\LocationsLocation;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $queryText = trim((string) $request->input('search', ''));

        $locations = collect();
        $devices = collect();

        if ($queryText !== '') {
            $pattern = '%' . $queryText . '%';

            $locations = LocationsLocation::query()
                ->with(['locations_typelocation', 'locations_operator'])
                ->where(function ($q) use ($pattern) {
                    $q->where('vnt_code', 'ilike', $pattern)
                      ->orWhere('name', 'ilike', $pattern)
                      ->orWhere('street', 'ilike', $pattern)
                      ->orWhere('city', 'ilike', $pattern)
                      ->orWhere('financial_code', 'ilike', $pattern)
                      ->orWhere('ip', 'ilike', $pattern);
                })
                ->orderBy('vnt_code')
                ->limit(100)
                ->get();

            $devices = DevicesDevice::query()
                ->with(['devices_devicetype', 'locations_location'])
                ->where(function ($q) use ($pattern) {
                    $q->where('serial_number', 'ilike', $pattern)
                      ->orWhere('short_name', 'ilike', $pattern)
                      ->orWhere('cabinet', 'ilike', $pattern)
                      ->orWhere('ip', 'ilike', $pattern)
                      ->orWhereHas('devices_devicetype', function ($sub) use ($pattern) {
                          $sub->where('name', 'ilike', $pattern);
                      })
                      ->orWhereHas('locations_location', function ($sub) use ($pattern) {
                          $sub->where('name', 'ilike', $pattern)
                              ->orWhere('vnt_code', 'ilike', $pattern);
                      });
                })
                ->orderBy('serial_number')
                ->limit(100)
                ->get();
        }

        return view('core.search', [
            'result' => [
                'search' => $queryText,
                'locations' => $locations,
                'devices' => $devices,
            ],
        ]);
    }
}