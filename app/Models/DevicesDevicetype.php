<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use App\Traits\LogsDjangoAdminAction;

/**
 * Class DevicesDevicetype
 * 
 * @property int $id
 * @property string $name
 * @property int $ccs_type_id
 * @property string|null $description
 * @property string|null $typ
 * @property string|null $shortcut
 * 
 * @property Collection|DevicesDevice[] $devices_devices
 * @property Collection|DevicesDevicetypeGroup[] $devices_devicetype_groups
 *
 * @package App\Models
 */
class DevicesDevicetype extends Model
{
    use LogsDjangoAdminAction;
	protected $table = 'devices_devicetype';
	public $timestamps = false;

	protected $casts = [
		'ccs_type_id' => 'int'
	];

	protected $fillable = [
		'name',
		'ccs_type_id',
		'description',
		'typ',
		'shortcut'
	];

	public function devices_devices()
	{
		return $this->hasMany(DevicesDevice::class, 'device_type_id');
	}

	public function devices_devicetype_groups()
	{
		return $this->hasMany(DevicesDevicetypeGroup::class, 'devicetype_id');
	}

	public function __toString(): string
	{
		return (string) $this->name;
	}
}
