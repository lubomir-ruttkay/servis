<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class CoreFaqmessage
 * 
 * @property int $id
 * @property Carbon $created
 * @property Carbon $modified
 * @property string|null $contact
 * @property string|null $text
 * @property bool $ended
 * @property int|null $author_id
 * @property string|null $ip
 * @property int|null $user_id
 * 
 * @property UsersUser|null $users_user
 *
 * @package App\Models
 */
class CoreFaqmessage extends Model
{
	protected $table = 'core_faqmessage';
	public $timestamps = false;

	protected $casts = [
		'created' => 'datetime',
		'modified' => 'datetime',
		'ended' => 'bool',
		'author_id' => 'int',
		'user_id' => 'int'
	];

	protected $fillable = [
		'created',
		'modified',
		'contact',
		'text',
		'ended',
		'author_id',
		'ip',
		'user_id'
	];

	public function users_user()
	{
		return $this->belongsTo(UsersUser::class, 'user_id');
	}
}
