<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomepageController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\MapController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\MonitoringController;
use App\Http\Controllers\CoreController;
use App\Http\Controllers\RvoStatsController;
use App\Http\Controllers\RvoCheckController;
use App\Http\Controllers\ServiceDocController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\DeviceController;

use Illuminate\Support\Facades\Route;

Route::get('/navod', [CoreController::class, 'manual'])->name('manual');
Route::get('/cookies', [CoreController::class, 'cookies'])->name('cookies');

Route::middleware('guest')->group(function () {
    Route::get('/prihlasenie', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/prihlasenie', [AuthController::class, 'login'])->name('login.post');
});

Route::middleware('auth')->group(function () {
    Route::get('/', [HomepageController::class, 'index'])->name('homepage');
    Route::post('/odhlasenie', [AuthController::class, 'logout'])->name('logout');
    Route::get('/odhlasenie', [AuthController::class, 'logout']); // ak máš v šablóne odkaz <a>

    // RVO overenia
    Route::get('/rvo/overenie', [RvoCheckController::class, 'show'])->name('rvo_check');
    Route::post('/rvo/overenie', [RvoCheckController::class, 'store'])->name('rvo_check.store');
    //Route::get('/rvo/zamestnanci', fn () => 'Overenia zamestnancov - v príprave')->name('bash_rvo_checks_list');
    //Route::get('/rvo/technici', fn () => 'Overenia technikov - v príprave')->name('service_bash_rvo_checks_list');
    Route::get('/rvo/statistika', [RvoStatsController::class, 'index'])->name('rvo_check_stats');
    Route::get('/rvo/overenia-podla-prevadzky', [RvoStatsController::class, 'byLocationList'])->name('rvo_check_loc_list');
    Route::get('/rvo/overenia-podla-prevadzky/{id}', [RvoStatsController::class, 'byLocationDetail'])->name('rvo_check_loc_stats');
    Route::get('/rvo/vysledok-rvo-kontroly/{id}', [RvoCheckController::class, 'result'])->name('rvo_check_result');
    
    // Prevádzky
    Route::get('/prevadzky/{operator?}', [LocationController::class, 'index'])
        ->where('operator', '^(?!detail|detail-modal|upravit).*$')
        ->name('locations_list');
    Route::get('/prevadzky/detail-prevadzky/{id}', [LocationController::class, 'detail'])->name('detail_location');
    Route::get('/prevadzky/detail-modal/{id}', [LocationController::class, 'detailModal'])->name('detail_location_modal');
    Route::get('/prevadzky/upravit-prevadzku/{id}', [LocationController::class, 'edit'])->name('edit_location');
    Route::post('/prevadzky/upravit-prevadzku/{id}', [LocationController::class, 'update'])->name('edit_location.update');

    // Zástupné routy pre monitoring zariadení z detailu prevádzky
    Route::get('/monitoring/nxcs', [MonitoringController::class, 'nxcsMonitor'])->name('nxcs_monitor');
    Route::get('/monitoring/pos-errors/{deviceId}', fn ($deviceId) => '<div class="modal-body">Last errors - v príprave</div>')->name('online_pos_errors');

    // Servisy
    Route::get('/servisy-mobil', fn () => 'Servisy mobil - v príprave')->name('mobile_services_list');
    Route::get('/servisy', [ServiceController::class, 'index'])->name('services_list');
    Route::get('/servis/detail-modal/{id}', [ServiceController::class, 'detailModal'])->name('service_detail_modal');    

    Route::get('/servisy/vytvorit-servisny-list/{id}', [ServiceDocController::class, 'create'])->name('create_sd');
    Route::post('/servisy/vytvorit-servisny-list/{id}', [ServiceDocController::class, 'store'])->name('create_sd.store');

    Route::get('/servisy/detail-servisu/{id}', [ServiceController::class, 'detail'])->name('service_detail');
    //Route::post('/servisy/detail/{id}/nahradny-diel', fn ($id) => "Pridať náhradný diel k servisu ($id) - v príprave")->name('add_repair_part');
    Route::get('/servisy/nahradny-diel/zmazat/{partId}', fn ($partId) => "Zmazať náhradný diel ($partId) - v príprave")->name('delete_repair_part');
    Route::get('/servisy/nahradne-diely/json', [ServiceController::class, 'partsJson'])->name('repair_parts_json');
    //Route::get('/servis/{id}/vytvorit-servisny-list', fn ($id) => "Vytvoriť servisný list k servisu ($id) - v príprave")->name('create_sd');
    Route::post('/servisy/detail-servisu/{id}', [ServiceController::class, 'addRepairPart'])->name('service_detail.add_part');

    Route::get('/servisy/priradit-skupinu-servisu/{id}/{groupName}', [ServiceController::class, 'changeGroup'])->name('change_group_service');
    
    // Export PDF servisného listu
    Route::get('/reporty/export-sd-pdf/{id}', [ReportController::class, 'exportSdPdf'])->name('export_sd_pdf');

    // Zástupné routy pre akcie z detailu servisu
    Route::get('/servisy/prebrat-servis/{id}', [ServiceController::class, 'takeService'])->name('take_service');

    Route::get('/servisy/opustit-servis/{id}', [ServiceController::class, 'leaveService'])->name('leave_service');
    //Route::get('/servis/doplnit-info/{id}', fn ($id) => "Doplniť údaje servisu ($id) - v príprave")->name('add_service_info');
    Route::get('/ukoncit-servis/{id}', [ServiceController::class, 'endServiceForm'])->name('end_service');
    Route::post('/ukoncit-servis/{id}', [ServiceController::class, 'endServiceStore'])->name('end_service.store');

    Route::get('/servis/{id}/pridat-informacie-k-servisu', [ServiceController::class, 'addInfoForm'])->name('add_service_info');
    Route::post('/servis/{id}/pridat-informacie-k-servisu', [ServiceController::class, 'storeInfo'])->name('add_service_info.store');

    // Odkazy z admin_homepage a user_homepage
    Route::get('/servisy/pridat-servis/{deviceId}', [ServiceController::class, 'create'])->name('add_service');
    Route::post('/servisy/pridat-servis/{deviceId}', [ServiceController::class, 'store'])->name('add_service.store');
    
    Route::get('/servisny-list/pdf/{id}', fn ($id) => "PDF servisného listu ($id) - v príprave")->name('export_sd_pdf');

    // Mapy a monitoring
    Route::get('/mapa/{id}', fn ($id) => "Mapa ($id) - v príprave")->name('show_map');
    //Route::get('/monitoring/online', fn () => 'Kontrola online - v príprave')->name('online_list');
    //Route::get('/monitoring/offline-mapa', fn () => 'Offline mapa - v príprave')->name('offline_map');

    Route::get('/monitoring/online-nxcs-monitor', fn () => 'Kontrola online nxcs monitoring - v príprave')->name('online_nxcs_monitor');

    // Exporty, dokumenty, návod a vyhľadávanie
    Route::get('/export/nxcs-prevadzky', [ReportController::class, 'nxcsLocations'])->name('nxcs_loc_rep');
    Route::get('/export/nase-prevadzky', [ReportController::class, 'ourLocations'])->name('our_loc_rep');
    Route::match(['get', 'post'], '/export/hotline', [ReportController::class, 'serviceExport'])->name('hotline_export');
    Route::get('/dokumenty', [CoreController::class, 'sharedDocs'])->name('shared_docs_list');
    Route::match(['get', 'post'], '/hladat', [SearchController::class, 'index'])->name('search');

    //Route::get('/prevadzky/detail/{id}', fn ($id) => "Detail prevádzky ($id) - v príprave")->name('detail_location');
    //Route::get('/prevadzky/detail-modal/{id}', fn ($id) => "Detail prevádzky modal ($id) - v príprave")->name('detail_location_modal');

    Route::get('/zariadenia/pridat-zariadenie/{locationId}', [DeviceController::class, 'create'])->name('add_device');
    Route::post('/zariadenia/pridat-zariadenie/{locationId}', [DeviceController::class, 'store'])->name('add_device.store');
    Route::get('/zariadenia/podrobnosti-o-zariadeni/{id}', [DeviceController::class, 'detail'])->name('device_detail');
    Route::get('/zariadenia/podrobnosti-o-zariadeni-modal/{id}', [DeviceController::class, 'detailModal'])->name('device_detail_modal');
    Route::get('/zariadenia/historia-zariadenia-modal/{id}', [DeviceController::class, 'historyModal'])->name('device_history_modal');
    Route::get('/zariadenia/ping-zariadenia/{id}', [DeviceController::class, 'pingModal'])->name('ping_device');
    Route::get('/zariadenia/upravit-zariadenie/{id}', [DeviceController::class, 'edit'])->name('edit_device');
    Route::post('/zariadenia/upravit-zariadenie/{id}', [DeviceController::class, 'update'])->name('edit_device.update');
    Route::get('/zariadenia/zmazat-zariadenie/{id}', [DeviceController::class, 'deleteConfirmModal'])->name('delete_device');
    Route::post('/zariadenia/zmazat-zariadenie/{id}', [DeviceController::class, 'destroy'])->name('delete_device.destroy');

    //mapa
    Route::get('/mapa/{id}', [MapController::class, 'show'])->name('show_map');
});
