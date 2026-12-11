<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\LogsDjangoAdminAction;

/**
 * Class DevicesDevicetypeGroup
 * 
 * @property int $id
 * @property int $devicetype_id
 * @property int $infogroup_id
 * 
 * @property DevicesDevicetype $devices_devicetype
 * @property DevicesInfogroup $devices_infogroup
 *
 * @package App\Models
 */
class DevicesDevicetypeGroup extends Model
{
    use LogsDjangoAdminAction;
	protected $table = 'devices_devicetype_groups';
	public $timestamps = false;

	protected $casts = [
		'devicetype_id' => 'int',
		'infogroup_id' => 'int'
	];

	protected $fillable = [
		'devicetype_id',
		'infogroup_id'
	];

	public function devices_devicetype()
	{
		return $this->belongsTo(DevicesDevicetype::class, 'devicetype_id');
	}

	public function devices_infogroup()
	{
		return $this->belongsTo(DevicesInfogroup::class, 'infogroup_id');
	}
}
