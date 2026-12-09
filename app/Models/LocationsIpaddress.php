<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class LocationsIpaddress
 * 
 * @property int $id
 * @property inet $ip
 *
 * @package App\Models
 */
class LocationsIpaddress extends Model
{
	protected $table = 'locations_ipaddress';
	public $timestamps = false;

	protected $casts = [
		'ip' => 'inet'
	];

	protected $fillable = [
		'ip'
	];
}
