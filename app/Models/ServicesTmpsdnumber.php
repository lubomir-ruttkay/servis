<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ServicesTmpsdnumber
 * 
 * @property int $id
 * @property Carbon $created
 * @property Carbon $modified
 * @property int $tmp_number
 *
 * @package App\Models
 */
class ServicesTmpsdnumber extends Model
{
	protected $table = 'services_tmpsdnumber';
	public $timestamps = false;

	protected $casts = [
		'created' => 'datetime',
		'modified' => 'datetime',
		'tmp_number' => 'int'
	];

	protected $fillable = [
		'created',
		'modified',
		'tmp_number'
	];
}
