<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use App\Traits\LogsDjangoAdminAction;

/**
 * Class LocationsLocation
 * 
 * @property int $id
 * @property int $vnt_code
 * @property string $name
 * @property string|null $street
 * @property string|null $city
 * @property string|null $connect
 * @property int|null $region_id
 * @property string|null $contact
 * @property int|null $service_zone_id
 * @property string|null $ip
 * @property int $ccs_id
 * @property int|null $location_type_id
 * @property string|null $financial_code
 * @property int $electron_id
 * @property bool $ended
 * @property int|null $operator_id
 * @property string|null $opening_hours
 * @property bool $pos
 * @property float|null $lat
 * @property float|null $lng
 * @property string|null $phone
 * @property int $cr_id
 * 
 * @property LocationsRegion|null $locations_region
 * @property LocationsServicezone|null $locations_servicezone
 * @property LocationsTypelocation|null $locations_typelocation
 * @property LocationsOperator|null $locations_operator
 * @property Collection|MaintenenceOnlinecheck[] $maintenence_onlinechecks
 * @property Collection|RvoBatchrvocheck[] $rvo_batchrvochecks
 * @property Collection|ServicesService[] $services_services
 * @property Collection|DevicesDevice[] $devices_devices
 * @property Collection|RvoAmlcheck[] $rvo_amlchecks
 * @property Collection|HistoryLocationhistory[] $history_locationhistories
 * @property Collection|LocationsLocdoc[] $locations_locdocs
 * @property Collection|RvoRvocheck[] $rvo_rvochecks
 * @property Collection|MonitoringMonitoringrecord[] $monitoring_monitoringrecords
 * @property Collection|UsersUserLocation[] $users_user_locations
 *
 * @package App\Models
 */
class LocationsLocation extends Model
{
    use LogsDjangoAdminAction;
	protected $table = 'locations_location';
	public $timestamps = false;

	protected $casts = [
		'vnt_code' => 'int',
		'region_id' => 'int',
		'service_zone_id' => 'int',
		'ccs_id' => 'int',
		'location_type_id' => 'int',
		'electron_id' => 'int',
		'ended' => 'bool',
		'operator_id' => 'int',
		'pos' => 'bool',
		'lat' => 'float',
		'lng' => 'float',
		'cr_id' => 'int'
	];

	protected $fillable = [
		'vnt_code',
		'name',
		'street',
		'city',
		'connect',
		'region_id',
		'contact',
		'service_zone_id',
		'ip',
		'ccs_id',
		'location_type_id',
		'financial_code',
		'electron_id',
		'ended',
		'operator_id',
		'opening_hours',
		'pos',
		'lat',
		'lng',
		'phone',
		'cr_id'
	];

	public function locations_region()
	{
		return $this->belongsTo(LocationsRegion::class, 'region_id');
	}

	public function locations_servicezone()
	{
		return $this->belongsTo(LocationsServicezone::class, 'service_zone_id');
	}

	public function locations_typelocation()
	{
		return $this->belongsTo(LocationsTypelocation::class, 'location_type_id');
	}

	public function locations_operator()
	{
		return $this->belongsTo(LocationsOperator::class, 'operator_id');
	}

	public function maintenence_onlinechecks()
	{
		return $this->hasMany(MaintenenceOnlinecheck::class, 'location_id');
	}

	public function rvo_batchrvochecks()
	{
		return $this->hasMany(RvoBatchrvocheck::class, 'location_id');
	}

	public function services_services()
	{
		return $this->hasMany(ServicesService::class, 'location_id');
	}

	public function devices_devices()
	{
		return $this->hasMany(DevicesDevice::class, 'location_id');
	}

	public function rvo_amlchecks()
	{
		return $this->hasMany(RvoAmlcheck::class, 'location_id');
	}

	public function history_locationhistories()
	{
		return $this->hasMany(HistoryLocationhistory::class, 'location_id');
	}

	public function locations_locdocs()
	{
		return $this->hasMany(LocationsLocdoc::class, 'location_id');
	}

	public function rvo_rvochecks()
	{
		return $this->hasMany(RvoRvocheck::class, 'location_id');
	}

	public function monitoring_monitoringrecords()
	{
		return $this->hasMany(MonitoringMonitoringrecord::class, 'location_id');
	}

	public function users_user_locations()
	{
		return $this->hasMany(UsersUserLocation::class, 'location_id');
	}

public function __toString(): string
{
	$base = trim("{$this->vnt_code} {$this->name}");
	$city = trim((string) ($this->city ?? ''));

	return $city !== '' ? "{$base} ({$city})" : $base;
}

	public function getAllMyDevices(): array
	{
		return $this->devices_devices
			->where('deleted', false)
			->groupBy('device_type_id')
			->map(function ($devices) {
				return [
					'type' => $devices->first()->devices_devicetype,
					'devices' => $devices,
				];
			})
			->values()
			->all();
	}

	/**
	 * Vráti posledné aktívne servisy prevádzky
	 * (ekvivalent Django location.get_low_users_services)
	 */
	public function getLowUsersServices()
	{
		return $this->services_services
			->where('ended', false)
			->sortByDesc('created')
			->take(10);
	}

	/**
	 * Zariadenia reprezentujúce linky / pripojenia na prevádzke
	 * (ekvivalent Django location.get_my_connects)
	 */
	public function getMyConnects()
	{
		return $this->devices_devices
			->where('deleted', false)
			->filter(function ($device) {
				// V Djangu boli linky/modemy označené typom v devices_devicetype (napr. typ = 'connect' alebo podobne)
				$typ = strtolower((string) ($device->devices_devicetype?->typ ?? ''));
				return in_array($typ, ['connect', 'linka', 'router', 'modem'], true);
			});
	}

	/**
	 * IP adresa pre prístup do CCS (ekvivalent Django location.get_css_ip)
	 */
	public function getCssIp(): string
	{
		if (empty($this->ip)) {
			return '';
		}

		// Ak má prevádzka napr. 10.x.y.1, CCS server býva na konkrétnom oktete (uprav podľa pôvodného Django modelu)
		return (string) $this->ip;
	}	

	// Pridaj do app/Models/LocationsLocation.php:

	public function hasCoordinates(): bool
	{
		return !empty($this->lat) && !empty($this->lng);
	}
}
