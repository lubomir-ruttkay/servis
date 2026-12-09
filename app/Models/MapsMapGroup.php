<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class MapsMapGroup
 * 
 * @property int $id
 * @property int $map_id
 * @property int $group_id
 * 
 * @property MapsMap $maps_map
 * @property UsersGroup $users_group
 *
 * @package App\Models
 */
class MapsMapGroup extends Model
{
	protected $table = 'maps_map_groups';
	public $timestamps = false;

	protected $casts = [
		'map_id' => 'int',
		'group_id' => 'int'
	];

	protected $fillable = [
		'map_id',
		'group_id'
	];

	public function maps_map()
	{
		return $this->belongsTo(MapsMap::class, 'map_id');
	}

	public function users_group()
	{
		return $this->belongsTo(UsersGroup::class, 'group_id');
	}
}
