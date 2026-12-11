<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use App\Traits\LogsDjangoAdminAction;

/**
 * Class LocationsOperator
 * 
 * @property int $id
 * @property string $name
 * @property string|null $description
 * @property bool $partner
 * @property string|null $aml_api_key
 * 
 * @property Collection|LocationsLocation[] $locations_locations
 *
 * @package App\Models
 */
class LocationsOperator extends Model
{
    use LogsDjangoAdminAction;
	protected $table = 'locations_operator';
	public $timestamps = false;

	protected $casts = [
		'partner' => 'bool'
	];

	protected $fillable = [
		'name',
		'description',
		'partner',
		'aml_api_key'
	];

	public function locations_locations()
	{
		return $this->hasMany(LocationsLocation::class, 'operator_id');
	}
}
