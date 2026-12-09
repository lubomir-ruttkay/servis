<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class DevicesInfogroup
 * 
 * @property int $id
 * @property string $name
 * @property string|null $mail
 * @property string|null $phone
 * 
 * @property Collection|DevicesDevicetypeGroup[] $devices_devicetype_groups
 *
 * @package App\Models
 */
class DevicesInfogroup extends Model
{
	protected $table = 'devices_infogroup';
	public $timestamps = false;

	protected $fillable = [
		'name',
		'mail',
		'phone'
	];

	public function devices_devicetype_groups()
	{
		return $this->hasMany(DevicesDevicetypeGroup::class, 'infogroup_id');
	}
}
