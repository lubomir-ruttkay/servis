<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class RvoServicebatchrvocheck
 * 
 * @property int $id
 * @property Carbon $created
 * @property Carbon $modified
 * @property string $first_name
 * @property string $last_name
 * @property string $birth_number
 * @property string|null $result
 * @property string|null $status_code
 *
 * @package App\Models
 */
class RvoServicebatchrvocheck extends Model
{
	protected $table = 'rvo_servicebatchrvocheck';
	public $timestamps = false;

	protected $casts = [
		'created' => 'datetime',
		'modified' => 'datetime'
	];

	protected $fillable = [
		'created',
		'modified',
		'first_name',
		'last_name',
		'birth_number',
		'result',
		'status_code'
	];
}
