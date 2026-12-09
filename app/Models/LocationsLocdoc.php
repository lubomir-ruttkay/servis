<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class LocationsLocdoc
 * 
 * @property int $id
 * @property Carbon $created
 * @property Carbon $modified
 * @property string $name
 * @property string $doc
 * @property int $location_id
 * 
 * @property LocationsLocation $locations_location
 *
 * @package App\Models
 */
class LocationsLocdoc extends Model
{
	protected $table = 'locations_locdoc';
	public $timestamps = false;

	protected $casts = [
		'created' => 'datetime',
		'modified' => 'datetime',
		'location_id' => 'int'
	];

	protected $fillable = [
		'created',
		'modified',
		'name',
		'doc',
		'location_id'
	];

	public function locations_location()
	{
		return $this->belongsTo(LocationsLocation::class, 'location_id');
	}
}
