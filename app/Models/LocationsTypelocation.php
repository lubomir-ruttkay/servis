<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use App\Traits\LogsDjangoAdminAction;

/**
 * Class LocationsTypelocation
 * 
 * @property int $id
 * @property string $name
 * @property string|null $description
 * 
 * @property Collection|LocationsLocation[] $locations_locations
 *
 * @package App\Models
 */
class LocationsTypelocation extends Model
{
    use LogsDjangoAdminAction;
	protected $table = 'locations_typelocation';
	public $timestamps = false;

	protected $fillable = [
		'name',
		'description'
	];

	public function locations_locations()
	{
		return $this->hasMany(LocationsLocation::class, 'location_type_id');
	}
}
