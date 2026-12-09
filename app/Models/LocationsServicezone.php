<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class LocationsServicezone
 * 
 * @property int $id
 * @property string $name
 * 
 * @property Collection|LocationsLocation[] $locations_locations
 *
 * @package App\Models
 */
class LocationsServicezone extends Model
{
	protected $table = 'locations_servicezone';
	public $timestamps = false;

	protected $fillable = [
		'name'
	];

	public function locations_locations()
	{
		return $this->hasMany(LocationsLocation::class, 'service_zone_id');
	}
}
