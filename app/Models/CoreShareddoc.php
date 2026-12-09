<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class CoreShareddoc
 * 
 * @property int $id
 * @property Carbon $created
 * @property Carbon $modified
 * @property string|null $name
 * @property string|null $doc
 *
 * @package App\Models
 */
class CoreShareddoc extends Model
{
	protected $table = 'core_shareddoc';
	public $timestamps = false;

	protected $casts = [
		'created' => 'datetime',
		'modified' => 'datetime'
	];

	protected $fillable = [
		'created',
		'modified',
		'name',
		'doc'
	];
}
