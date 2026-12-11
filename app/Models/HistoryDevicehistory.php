<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use App\Traits\LogsDjangoAdminAction;

/**
 * Class HistoryDevicehistory
 * 
 * @property int $id
 * @property Carbon $created
 * @property Carbon $modified
 * @property int $device_id
 * @property int|null $user_id
 * @property string|null $action
 * @property int|null $service_id
 * @property string|null $note
 * @property string|null $ip
 * 
 * @property DevicesDevice $devices_device
 * @property UsersUser|null $users_user
 * @property ServicesService|null $services_service
 *
 * @package App\Models
 */
class HistoryDevicehistory extends Model
{
    use LogsDjangoAdminAction;
	protected $table = 'history_devicehistory';
	public $timestamps = false;

	protected $casts = [
		'created' => 'datetime',
		'modified' => 'datetime',
		'device_id' => 'int',
		'user_id' => 'int',
		'service_id' => 'int'
	];

	protected $fillable = [
		'created',
		'modified',
		'device_id',
		'user_id',
		'action',
		'service_id',
		'note',
		'ip'
	];

	public function devices_device()
	{
		return $this->belongsTo(DevicesDevice::class, 'device_id');
	}

	public function users_user()
	{
		return $this->belongsTo(UsersUser::class, 'user_id');
	}

	public function services_service()
	{
		return $this->belongsTo(ServicesService::class, 'service_id');
	}
}
