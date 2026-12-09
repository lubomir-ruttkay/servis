<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class RvoBatchrvocheck
 * 
 * @property int $id
 * @property Carbon $created
 * @property Carbon $modified
 * @property string $first_name
 * @property string $last_name
 * @property string $birth_number
 * @property string|null $status_code
 * @property string|null $result
 * @property int $location_id
 * 
 * @property LocationsLocation $locations_location
 *
 * @package App\Models
 */
class RvoBatchrvocheck extends Model
{
	protected $table = 'rvo_batchrvocheck';
	public $timestamps = false;

	protected $casts = [
		'created' => 'datetime',
		'modified' => 'datetime',
		'location_id' => 'int'
	];

	protected $fillable = [
		'created',
		'modified',
		'first_name',
		'last_name',
		'birth_number',
		'status_code',
		'result',
		'location_id'
	];

	public function locations_location()
	{
		return $this->belongsTo(LocationsLocation::class, 'location_id');
	}
}
