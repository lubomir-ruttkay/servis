<?php

namespace App\Http\Controllers;

use App\Models\MapsMap;

class MapController extends Controller
{
    public function show(int $id)
    {
        $map = MapsMap::findOrFail($id);
        $services = $map->getActiveServices();

        // Pripravíme čisté pole pre Leaflet (len servisy s platnými súradnicami)
        $markers = $services
            ->filter(fn ($service) => $service->locations_location && $service->locations_location->hasCoordinates())
            ->map(function ($service) {
                $loc = $service->locations_location;
                $dev = $service->devices_device;
                $shortcut = strtolower((string) ($dev?->devices_devicetype?->shortcut ?? ''));

                return [
                    'id' => $service->id,
                    'lat' => (float) $loc->lat,
                    'lng' => (float) $loc->lng,
                    'shortcut' => $shortcut,
                    'device' => (string) $dev,
                    'location' => (string) $loc,
                    'note' => (string) ($service->note ?? ''),
                    'detailUrl' => route('service_detail_modal', ['id' => $service->id]),
                ];
            })
            ->values();

        return view('maps.show_map', [
            'map' => $map,
            'markers' => $markers,
        ]);
    }
}