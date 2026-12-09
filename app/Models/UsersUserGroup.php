<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class UsersUserGroup
 * 
 * @property int $id
 * @property int $user_id
 * @property int $group_id
 * 
 * @property UsersUser $users_user
 * @property AuthGroup $auth_group
 *
 * @package App\Models
 */
class UsersUserGroup extends Model
{
	protected $table = 'users_user_groups';
	public $timestamps = false;

	protected $casts = [
		'user_id' => 'int',
		'group_id' => 'int'
	];

	protected $fillable = [
		'user_id',
		'group_id'
	];

	public function users_user()
	{
		return $this->belongsTo(UsersUser::class, 'user_id');
	}

	public function auth_group()
	{
		return $this->belongsTo(AuthGroup::class, 'group_id');
	}
}
