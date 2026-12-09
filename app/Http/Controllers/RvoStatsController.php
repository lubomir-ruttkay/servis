<?php

namespace App\Http\Controllers;

use App\Models\RvoRvocheck;
use App\Models\RvoRvodbinfo;
use App\Models\LocationsLocation;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class RvoStatsController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        if (!($user->is_superuser || $user->is_staff)) {
            return redirect()->route('homepage');
        }

        // Info o aktuálnej RVO databáze
        $rvoDbInfo = RvoRvodbinfo::query()
            ->orderByDesc('id')
            ->first();

        // Celkové počty a rozsah dátumov bez načítania všetkých riadkov do pamäte
        $totalChecks = RvoRvocheck::query()->count();
        $bannedTotalCount = RvoRvocheck::query()
            ->where('result', 'True')
            ->count();

        $rvoStart = RvoRvocheck::query()
            ->orderBy('created')
            ->first();

        $rvoEnd = RvoRvocheck::query()
            ->orderByDesc('created')
            ->first();

        // Graf za posledných 7 dní – kontroly s vylúčenými osobami (result = 'True')
        $sevenDaysAgo = Carbon::now()->subDays(7)->startOfDay();
        $recentBanned = RvoRvocheck::query()
            ->where('result', 'True')
            ->where('created', '>=', $sevenDaysAgo)
            ->orderBy('created')
            ->get(['created']);

        $groupedByDay = [];
        foreach ($recentBanned as $item) {
            if ($item->created) {
                $dayKey = Carbon::parse($item->created)->format('d.m.');
                $groupedByDay[$dayKey] = ($groupedByDay[$dayKey] ?? 0) + 1;
            }
        }

        $days = array_keys($groupedByDay);
        $counts = array_values($groupedByDay);

        // Zoznam kontrol s vylúčenými osobami (stránkované po 100)
        $banedChecksList = RvoRvocheck::query()
            ->where('result', 'True')
            ->with(['locations_location.locations_operator'])
            ->orderByDesc('created')
            ->paginate(100);

        return view('rvo.rvo_checks_stats_view', [
            'rvo_db_info' => $rvoDbInfo,
            'total_checks' => $totalChecks,
            'baned_checks_all_count' => $bannedTotalCount,
            'rvo_start' => $rvoStart,
            'rvo_end' => $rvoEnd,
            'days' => $days,
            'counts' => $counts,
            'baned_checks_list' => $banedChecksList,
        ]);
    }

    public function byLocationList(Request $request)
    {
        $user = $request->user();
        if (!($user->is_superuser || $user->is_staff)) {
            return redirect()->route('homepage');
        }

        $locations = LocationsLocation::query()
            ->whereHas('locations_operator', function ($q) {
                $q->whereIn('name', ['CBG', 'CBGMR']);
            })
            ->whereHas('rvo_rvochecks')
            ->withCount('rvo_rvochecks')
            ->orderBy('vnt_code')
            ->get();

        return view('rvo.rvo_checks_by_location_list', [
            'locations' => $locations,
        ]);
    }

    public function byLocationDetail(Request $request, int $id)
    {
        $user = $request->user();
        if (!($user->is_superuser || $user->is_staff)) {
            return redirect()->route('homepage');
        }

        $location = LocationsLocation::findOrFail($id);

        $twentyDaysAgo = Carbon::now()->subDays(20)->startOfDay();
        $checks = RvoRvocheck::query()
            ->where('location_id', $location->id)
            ->where('created', '>=', $twentyDaysAgo)
            ->orderBy('created')
            ->get(['created']);

        $groupedByDay = [];
        foreach ($checks as $item) {
            if ($item->created) {
                $dayKey = Carbon::parse($item->created)->format('d.m.');
                $groupedByDay[$dayKey] = ($groupedByDay[$dayKey] ?? 0) + 1;
            }
        }

        return view('rvo.rvo_checks_by_location_view', [
            'location' => $location,
            'days' => array_keys($groupedByDay),
            'counts' => array_values($groupedByDay),
        ]);
    }    
}