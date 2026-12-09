<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class UsersUserUserPermission
 * 
 * @property int $id
 * @property int $user_id
 * @property int $permission_id
 * 
 * @property UsersUser $users_user
 * @property AuthPermission $auth_permission
 *
 * @package App\Models
 */
class UsersUserUserPermission extends Model
{
	protected $table = 'users_user_user_permissions';
	public $timestamps = false;

	protected $casts = [
		'user_id' => 'int',
		'permission_id' => 'int'
	];

	protected $fillable = [
		'user_id',
		'permission_id'
	];

	public function users_user()
	{
		return $this->belongsTo(UsersUser::class, 'user_id');
	}

	public function auth_permission()
	{
		return $this->belongsTo(AuthPermission::class, 'permission_id');
	}
}
