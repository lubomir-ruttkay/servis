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
 * Class ServicesService
 * 
 * @property int $id
 * @property Carbon $created
 * @property Carbon $modified
 * @property string|null $serial_number
 * @property string|null $note
 * @property string $contact
 * @property string|null $note_service
 * @property int $duration
 * @property string|null $ip
 * @property int|null $location_id
 * @property int $service_status_id
 * @property int|null $user_id
 * @property int|null $device_id
 * @property bool $ended
 * @property int|null $creator_id
 * @property int|null $group_id
 * @property bool $hotline
 * 
 * @property LocationsLocation|null $locations_location
 * @property ServicesServicestatus $services_servicestatus
 * @property UsersUser|null $users_user
 * @property DevicesDevice|null $devices_device
 * @property UsersGroup|null $users_group
 * @property Collection|HistoryServicehistory[] $history_servicehistories
 * @property Collection|ServicesRepairpart[] $services_repairparts
 * @property Collection|HistoryDevicehistory[] $history_devicehistories
 * @property Collection|ServicesServicedocService[] $services_servicedoc_services
 *
 * @package App\Models
 */
class ServicesService extends Model
{
    use LogsDjangoAdminAction;
	protected $table = 'services_service';
	public $timestamps = false;

	protected $casts = [
		'created' => 'datetime',
		'modified' => 'datetime',
		'duration' => 'int',
		'location_id' => 'int',
		'service_status_id' => 'int',
		'user_id' => 'int',
		'device_id' => 'int',
		'ended' => 'bool',
		'creator_id' => 'int',
		'group_id' => 'int',
		'hotline' => 'bool'
	];

	protected $fillable = [
		'created',
		'modified',
		'serial_number',
		'note',
		'contact',
		'note_service',
		'duration',
		'ip',
		'location_id',
		'service_status_id',
		'user_id',
		'device_id',
		'ended',
		'creator_id',
		'group_id',
		'hotline'
	];

	public function locations_location()
	{
		return $this->belongsTo(LocationsLocation::class, 'location_id');
	}

	public function services_servicestatus()
	{
		return $this->belongsTo(ServicesServicestatus::class, 'service_status_id');
	}

	public function users_user()
	{
		return $this->belongsTo(UsersUser::class, 'creator_id');
	}

	public function devices_device()
	{
		return $this->belongsTo(DevicesDevice::class, 'device_id');
	}

	public function users_group()
	{
		return $this->belongsTo(UsersGroup::class, 'group_id');
	}

	public function history_servicehistories()
	{
		return $this->hasMany(HistoryServicehistory::class, 'service_id');
	}

	public function services_repairparts()
	{
		return $this->hasMany(ServicesRepairpart::class, 'service_id');
	}

	public function history_devicehistories()
	{
		return $this->hasMany(HistoryDevicehistory::class, 'service_id');
	}

	public function services_servicedoc_services()
	{
		return $this->hasMany(ServicesServicedocService::class, 'service_id');
	}

	public function assignedUser()
	{
		return $this->belongsTo(UsersUser::class, 'user_id');
	}

	public function creator()
	{
		return $this->belongsTo(UsersUser::class, 'creator_id');
	}	

	public function docs()
	{
		return $this->belongsToMany(
			ServicesServicedoc::class,
			'services_servicedoc_services',
			'service_id',
			'servicedoc_id'
		);
	}

	public function getLowUsersHistories()
	{
		return $this->history_servicehistories
			->where('service_only', false)
			->sortByDesc('created');
	}	
}
