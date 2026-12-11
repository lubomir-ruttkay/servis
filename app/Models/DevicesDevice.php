<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use App\Traits\LogsDjangoAdminAction;

/**
 * Class DevicesDevice
 * 
 * @property int $id
 * @property Carbon $created
 * @property Carbon $modified
 * @property string|null $serial_number
 * @property int $device_type_id
 * @property int $location_id
 * @property bool $deleted
 * @property string|null $ip
 * @property int $ccs_id
 * @property string|null $short_name
 * @property string|null $cabinet
 * 
 * @property DevicesDevicetype $devices_devicetype
 * @property LocationsLocation $locations_location
 * @property Collection|ServicesService[] $services_services
 * @property Collection|HistoryDevicehistory[] $history_devicehistories
 *
 * @package App\Models
 */
class DevicesDevice extends Model
{
    use LogsDjangoAdminAction;
	protected $table = 'devices_device';
	public $timestamps = false;

	protected $casts = [
		'created' => 'datetime',
		'modified' => 'datetime',
		'device_type_id' => 'int',
		'location_id' => 'int',
		'deleted' => 'bool',
		'ccs_id' => 'int'
	];

	protected $fillable = [
		'created',
		'modified',
		'serial_number',
		'device_type_id',
		'location_id',
		'deleted',
		'ip',
		'ccs_id',
		'short_name',
		'cabinet'
	];

	public function devices_devicetype()
	{
		return $this->belongsTo(DevicesDevicetype::class, 'device_type_id');
	}

	public function locations_location()
	{
		return $this->belongsTo(LocationsLocation::class, 'location_id');
	}

	public function services_services()
	{
		return $this->hasMany(ServicesService::class, 'device_id');
	}

	public function history_devicehistories()
	{
		return $this->hasMany(HistoryDevicehistory::class, 'device_id');
	}

	public function __toString(): string
	{
		$type = $this->devices_devicetype?->name ?? '';
		$short = $this->short_name ? "({$this->short_name}) " : '';
		return trim("{$short}{$type} - {$this->serial_number}");
	}

	public function needService(): bool
	{
		// Využije už načítanú kolekciu services_services (žiadny N+1 dotaz)
		return $this->services_services->contains('ended', false);
	}
}
