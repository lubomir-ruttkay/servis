<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class RvoTraceperson
 * 
 * @property int $id
 * @property Carbon $created
 * @property Carbon $modified
 * @property string|null $first_name
 * @property string|null $last_name
 *
 * @package App\Models
 */
class RvoTraceperson extends Model
{
	protected $table = 'rvo_tracepeople';
	public $timestamps = false;

	protected $casts = [
		'created' => 'datetime',
		'modified' => 'datetime'
	];

	protected $fillable = [
		'created',
		'modified',
		'first_name',
		'last_name'
	];
}
