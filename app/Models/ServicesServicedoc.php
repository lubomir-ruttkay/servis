<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ServicesServicedoc
 * 
 * @property int $id
 * @property Carbon $created
 * @property Carbon $modified
 * @property int $sd_number
 * @property bool $ended
 * @property int|null $user_id
 * @property Carbon|null $date
 * @property string|null $city
 * @property bool $claims
 * @property Carbon|null $client_date
 * @property string|null $client_name
 * @property int|null $ended_by_id
 * @property float|null $hour
 * @property int|null $km
 * @property string|null $loc_code
 * @property int|null $p1
 * @property int|null $p1010
 * @property int|null $p1011
 * @property int|null $p1020
 * @property int|null $p1021
 * @property int|null $p1040
 * @property int|null $p1041
 * @property int|null $p1042
 * @property int|null $p1050
 * @property int|null $p1051
 * @property int|null $p1530
 * @property int|null $p2
 * @property int|null $p3
 * @property int|null $p4
 * @property int|null $p5
 * @property int|null $p6
 * @property int|null $p7
 * @property int|null $p8
 * @property bool $warranty_list
 * @property int|null $p1010a
 * @property int|null $p1011a
 * @property int|null $p1020a
 * @property int|null $p1021a
 * @property int|null $p1040a
 * @property int|null $p1041a
 * @property int|null $p1042a
 * @property int|null $p1050a
 * @property int|null $p1051a
 * @property int|null $p1530a
 * @property int|null $p1a
 * @property int|null $p2a
 * @property int|null $p3a
 * @property int|null $p4a
 * @property int|null $p5a
 * @property int|null $p6a
 * @property int|null $p7a
 * @property int|null $p8a
 * @property string|null $operator
 * @property string|null $part1
 * @property string|null $part2
 * @property string|null $part3
 * @property string|null $part4
 * @property string|null $part5
 * @property string|null $part6
 * @property int|null $part1_ks
 * @property int|null $part2_ks
 * @property int|null $part3_ks
 * @property int|null $part4_ks
 * @property int|null $part5_ks
 * @property int|null $part6_ks
 * 
 * @property UsersUser|null $users_user
 * @property Collection|ServicesServicedocService[] $services_servicedoc_services
 *
 * @package App\Models
 */
class ServicesServicedoc extends Model
{
	protected $table = 'services_servicedoc';
	public $timestamps = false;

	protected $casts = [
		'created' => 'datetime',
		'modified' => 'datetime',
		'sd_number' => 'int',
		'ended' => 'bool',
		'user_id' => 'int',
		'date' => 'datetime',
		'claims' => 'bool',
		'client_date' => 'datetime',
		'ended_by_id' => 'int',
		'hour' => 'float',
		'km' => 'int',
		'p1' => 'int',
		'p1010' => 'int',
		'p1011' => 'int',
		'p1020' => 'int',
		'p1021' => 'int',
		'p1040' => 'int',
		'p1041' => 'int',
		'p1042' => 'int',
		'p1050' => 'int',
		'p1051' => 'int',
		'p1530' => 'int',
		'p2' => 'int',
		'p3' => 'int',
		'p4' => 'int',
		'p5' => 'int',
		'p6' => 'int',
		'p7' => 'int',
		'p8' => 'int',
		'warranty_list' => 'bool',
		'p1010a' => 'int',
		'p1011a' => 'int',
		'p1020a' => 'int',
		'p1021a' => 'int',
		'p1040a' => 'int',
		'p1041a' => 'int',
		'p1042a' => 'int',
		'p1050a' => 'int',
		'p1051a' => 'int',
		'p1530a' => 'int',
		'p1a' => 'int',
		'p2a' => 'int',
		'p3a' => 'int',
		'p4a' => 'int',
		'p5a' => 'int',
		'p6a' => 'int',
		'p7a' => 'int',
		'p8a' => 'int',
		'part1_ks' => 'int',
		'part2_ks' => 'int',
		'part3_ks' => 'int',
		'part4_ks' => 'int',
		'part5_ks' => 'int',
		'part6_ks' => 'int'
	];

	protected $fillable = [
		'created',
		'modified',
		'sd_number',
		'ended',
		'user_id',
		'date',
		'city',
		'claims',
		'client_date',
		'client_name',
		'ended_by_id',
		'hour',
		'km',
		'loc_code',
		'p1',
		'p1010',
		'p1011',
		'p1020',
		'p1021',
		'p1040',
		'p1041',
		'p1042',
		'p1050',
		'p1051',
		'p1530',
		'p2',
		'p3',
		'p4',
		'p5',
		'p6',
		'p7',
		'p8',
		'warranty_list',
		'p1010a',
		'p1011a',
		'p1020a',
		'p1021a',
		'p1040a',
		'p1041a',
		'p1042a',
		'p1050a',
		'p1051a',
		'p1530a',
		'p1a',
		'p2a',
		'p3a',
		'p4a',
		'p5a',
		'p6a',
		'p7a',
		'p8a',
		'operator',
		'part1',
		'part2',
		'part3',
		'part4',
		'part5',
		'part6',
		'part1_ks',
		'part2_ks',
		'part3_ks',
		'part4_ks',
		'part5_ks',
		'part6_ks'
	];

	public function users_user()
	{
		return $this->belongsTo(UsersUser::class, 'ended_by_id');
	}

	public function services_servicedoc_services()
	{
		return $this->hasMany(ServicesServicedocService::class, 'servicedoc_id');
	}

	public function services()
	{
		return $this->belongsToMany(
			ServicesService::class,
			'services_servicedoc_services',
			'servicedoc_id',
			'service_id'
		);
	}	

	public function user()
	{
		return $this->belongsTo(UsersUser::class, 'user_id');
	}

	public function __toString(): string
	{
		return (string) ($this->sd_number ?? "SL #{$this->id}");
	}	
}
