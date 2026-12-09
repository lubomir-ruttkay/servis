<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class UsersUserLocation
 * 
 * @property int $id
 * @property int $user_id
 * @property int $location_id
 * 
 * @property UsersUser $users_user
 * @property LocationsLocation $locations_location
 *
 * @package App\Models
 */
class UsersUserLocation extends Model
{
	protected $table = 'users_user_locations';
	public $timestamps = false;

	protected $casts = [
		'user_id' => 'int',
		'location_id' => 'int'
	];

	protected $fillable = [
		'user_id',
		'location_id'
	];

	public function users_user()
	{
		return $this->belongsTo(UsersUser::class, 'user_id');
	}

	public function locations_location()
	{
		return $this->belongsTo(LocationsLocation::class, 'location_id');
	}
}
