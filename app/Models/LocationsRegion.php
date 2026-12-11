<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use App\Traits\LogsDjangoAdminAction;

/**
 * Class LocationsRegion
 * 
 * @property int $id
 * @property string $name
 * @property string $short_name
 * @property int $map_x
 * @property int $map_y
 * 
 * @property Collection|LocationsLocation[] $locations_locations
 *
 * @package App\Models
 */
class LocationsRegion extends Model
{
    use LogsDjangoAdminAction;
	protected $table = 'locations_region';
	public $timestamps = false;

	protected $casts = [
		'map_x' => 'int',
		'map_y' => 'int'
	];

	protected $fillable = [
		'name',
		'short_name',
		'map_x',
		'map_y'
	];

	public function locations_locations()
	{
		return $this->hasMany(LocationsLocation::class, 'region_id');
	}
}
