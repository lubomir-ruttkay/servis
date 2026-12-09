<?php

namespace App\Http\Controllers;

use App\Models\LocationsLocation;
use App\Models\RvoRvocheck;
use App\Models\RvoRvodbinfo;
use App\Services\AmlApiService;
use App\Services\BirthNumberValidator;
use App\Services\RvoApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Session;

class RvoCheckController extends Controller
{
    public function show(Request $request)
    {
        $rvoDbInfo = RvoRvodbinfo::query()
            ->orderByDesc('id')
            ->first();

        return view('rvo.rvo_check', [
            'rvo_db_info' => $rvoDbInfo,
            'next_url' => $request->query('next_url', ''),
        ]);
    }

    public function store(Request $request, RvoApiService $rvoApi, AmlApiService $amlApi, RvoRvocheck $check)
    {
        $time1 = new \DateTimeImmutable();
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'birth_number' => ['nullable', 'string', 'max:13'],
            'birth_date' => ['nullable', 'string', 'max:20'],
            'id_number' => ['nullable', 'string', 'max:30'],
            'id_country' => ['nullable', 'string', 'max:3'],
        ]);

        $firstName = trim($validated['first_name']);
        $lastName = trim($validated['last_name']);
        $birthNumber = trim((string) ($validated['birth_number'] ?? ''));
        $birthDateRaw = trim((string) ($validated['birth_date'] ?? ''));
        $birthDateDb = null;

        if ($birthDateRaw !== '') {
            try {
                if (preg_match('/^\d{2}\.\d{2}\.\d{4}$/', $birthDateRaw)) {
                    $parsed = Carbon::createFromFormat('d.m.Y', $birthDateRaw);
                } elseif (preg_match('/^\d{4}-\d{2}-\d{2}$/', $birthDateRaw)) {
                    $parsed = Carbon::createFromFormat('Y-m-d', $birthDateRaw);
                } else {
                    return back()
                        ->withInput()
                        ->withErrors(['birth_date' => trans('Zadajte datum narodenia vo formate dd.mm.YYYY.')]);
                }

                if (!$parsed || $parsed->year < 1950 || $parsed->year > 2018) {
                    return back()
                        ->withInput()
                        ->withErrors(['birth_date' => trans('Datum narodenia musi byt v rozsahu 1950 - 2018.')]);
                }

                $birthDateDb = $parsed->format('Y-m-d');
            } catch (\Throwable $e) {
                return back()
                    ->withInput()
                    ->withErrors(['birth_date' => trans('Zadajte datum narodenia vo formate dd.mm.YYYY.')]);
            }
        }

        if ($birthNumber === '' && $birthDateDb === null) {
            return back()
                ->withInput()
                ->withErrors(['birth_number' => trans('Musite vyplnit rodne cislo, alebo datum narodenia.')]);
        }

        if ($birthNumber !== '' && !BirthNumberValidator::isValid($birthNumber)) {
            return back()
                ->withInput()
                ->withErrors(['birth_number' => trans('Chyba v rodnom cisle!')]);
        }

        $user = $request->user();
        $location = method_exists($user, 'locations')
            ? $user->locations()->with('locations_operator')->first()
            : null;
        //dd($location);
        if (!$location) {
            $location = LocationsLocation::with('locations_operator')->find(420)
                ?? LocationsLocation::with('locations_operator')->first();
        }
        //dd($location);
        // Ak je zadané rodné číslo, posiela sa do API birth_date = null (ako v pôvodnom RvoCheckForm.save)
        $apiBirthDate = $birthNumber !== '' ? null : $birthDateDb;

        //Spustenie kontroly osoby cez RVO API
        $apiResult = $rvoApi->checkPerson(
            $firstName,
            $lastName,
            $birthNumber !== '' ? $birthNumber : null,
            $apiBirthDate,
            $location
        );

        //Spustenie kontroly osoby cez AML API
        $id_number = $validated['id_number'] ?? "";
        if (!$id_number) $id_number = "";
        $id_country = $validated['id_country'] ?? "";
        if (!$id_country) $id_country = "";
        $outcome = $amlApi->checkPerson(
            $firstName,
            $lastName,
            $id_number,
            $id_country,
            $birthDateRaw,
            $birthNumber,
            $user,
            $location,
            $request->ip()
        );
        //dd($outcome);

        $check->user_id = $user->id;
        $check->location_id = $location?->id;
        $check->ip = $request->ip();
        $check->first_name = $firstName;
        $check->last_name = $lastName;
        $check->birth_number = $birthNumber !== '' ? $birthNumber : null;
        $check->birth_date = $birthNumber !== '' ? null : $birthDateDb;
        $check->id_number = !empty($validated['id_number']) ? trim($validated['id_number']) : null;
        $check->id_country = !empty($validated['id_country']) ? strtoupper(trim($validated['id_country'])) : null;
        $check->status_code = $apiResult['status_code'];
        $check->status = $apiResult['status'];
        $check->result = $apiResult['result'];
        $check->data = Str::limit($apiResult['data'], 97);
        $check->save();
//dd($apiResult);

       /* if (!$outcome['ok']) {
            return back()
                ->withInput()
                ->with('error', $outcome['error'] ?? trans('Overovanie osoby v AML zlyhalo.'));
        }*/

        /*if (($outcome['ok']) and ($outcome['result'] === 'True')) {
            return back()
                ->withInput()
                ->with('error', trans('Osoba ma AML zaznam.'));
        }     */   

        if (!$apiResult['ok']) {
            $error = $apiResult['error'] . " ". strip_tags($apiResult['data']);
            return back()
                ->withInput()
                ->withErrors(['rvo' => $error]);
        }

        $excluded = $apiResult['result'] === 'True';
        $message = $excluded
            ? trans('Hrac nemoze vstupit do herne !')
            : trans('Hrac moze vstupit do herne.');

        $time2 = new \DateTimeImmutable();
        $startSeconds = (float) $time1->format('U.u');
        $endSeconds   = (float) $time2->format('U.u');
        $diffInMilliseconds = (int) round(($endSeconds - $startSeconds) * 1000);
        Session::put('rvo_check_time', $diffInMilliseconds);
        return redirect()
            ->route('rvo_check_result', ['id' => $check->id]);
    }

    public function result(int $id)
    {
        $time = Session::get('rvo_check_time');
        $check = RvoRvocheck::query()->findOrFail($id);

        $rvoDbInfo = RvoRvodbinfo::query()
            ->orderByDesc('id')
            ->first();

        return view('rvo.rvo_check_view', [
            'check' => $check,
            'rvo_db_info' => $rvoDbInfo,
            'rvo_check_time' => $time,
        ]);
    }    
}