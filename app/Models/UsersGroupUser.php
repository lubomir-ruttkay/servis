<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class UsersGroupUser
 * 
 * @property int $id
 * @property int $group_id
 * @property int $user_id
 * 
 * @property UsersGroup $users_group
 * @property UsersUser $users_user
 *
 * @package App\Models
 */
class UsersGroupUser extends Model
{
	protected $table = 'users_group_users';
	public $timestamps = false;

	protected $casts = [
		'group_id' => 'int',
		'user_id' => 'int'
	];

	protected $fillable = [
		'group_id',
		'user_id'
	];

	public function users_group()
	{
		return $this->belongsTo(UsersGroup::class, 'group_id');
	}

	public function users_user()
	{
		return $this->belongsTo(UsersUser::class, 'user_id');
	}
}
