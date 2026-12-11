<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use App\Traits\LogsDjangoAdminAction;

/**
 * Class RvoRvodbinfo
 * 
 * @property int $id
 * @property Carbon $created
 * @property Carbon $modified
 * @property int $seq_number
 *
 * @package App\Models
 */
class RvoRvodbinfo extends Model
{
    use LogsDjangoAdminAction;
	protected $table = 'rvo_rvodbinfo';
	public $timestamps = false;

	protected $casts = [
		'created' => 'datetime',
		'modified' => 'datetime',
		'seq_number' => 'int'
	];

	protected $fillable = [
		'created',
		'modified',
		'seq_number'
	];
}
