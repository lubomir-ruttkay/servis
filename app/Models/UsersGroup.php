<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Class UsersGroup
 * 
 * @property int $id
 * @property string $name
 * @property string|null $mail
 * @property string|null $description
 * 
 * @property Collection|ServicesService[] $services_services
 * @property Collection|MapsMapGroup[] $maps_map_groups
 * @property Collection|UsersGroupUser[] $users_group_users
 *
 * @package App\Models
 */
class UsersGroup extends Model
{
	protected $table = 'users_group';
	public $timestamps = false;

	protected $fillable = [
		'name',
		'mail',
		'description'
	];

	public function services_services()
	{
		return $this->hasMany(ServicesService::class, 'group_id');
	}

	public function maps_map_groups()
	{
		return $this->hasMany(MapsMapGroup::class, 'group_id');
	}

	public function users_group_users()
	{
		return $this->hasMany(UsersGroupUser::class, 'group_id');
	}

	public function users(): BelongsToMany
	{
		return $this->belongsToMany(
			UsersUser::class,
			'users_group_users',
			'group_id',
			'user_id'
		);
    }
}
