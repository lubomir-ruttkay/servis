<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class MaintenenceOnlinecheck
 * 
 * @property int $id
 * @property Carbon $created
 * @property Carbon $modified
 * @property string $name
 * @property int $electron_id
 * @property int $short_number
 * @property int $sn
 * @property int $status
 * @property int|null $location_id
 * 
 * @property LocationsLocation|null $locations_location
 *
 * @package App\Models
 */
class MaintenenceOnlinecheck extends Model
{
	protected $table = 'maintenence_onlinecheck';
	public $timestamps = false;

	protected $casts = [
		'created' => 'datetime',
		'modified' => 'datetime',
		'electron_id' => 'int',
		'short_number' => 'int',
		'sn' => 'int',
		'status' => 'int',
		'location_id' => 'int'
	];

	protected $fillable = [
		'created',
		'modified',
		'name',
		'electron_id',
		'short_number',
		'sn',
		'status',
		'location_id'
	];

	public function locations_location()
	{
		return $this->belongsTo(LocationsLocation::class, 'location_id');
	}
}
