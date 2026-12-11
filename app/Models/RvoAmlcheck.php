<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use App\Traits\LogsDjangoAdminAction;

/**
 * Class RvoAmlcheck
 * 
 * @property int $id
 * @property Carbon $created
 * @property Carbon $modified
 * @property string|null $ip
 * @property string $first_name
 * @property string $last_name
 * @property string $id_number
 * @property Carbon|null $birth_date
 * @property string|null $status_code
 * @property string|null $status
 * @property string|null $result
 * @property string|null $data
 * @property int $location_id
 * @property int $user_id
 * @property string|null $id_country
 * @property string $birth_number
 * 
 * @property LocationsLocation $locations_location
 * @property UsersUser $users_user
 *
 * @package App\Models
 */
class RvoAmlcheck extends Model
{
    use LogsDjangoAdminAction;
	protected $table = 'rvo_amlcheck';
	public $timestamps = false;

	protected $casts = [
		'created' => 'datetime',
		'modified' => 'datetime',
		'birth_date' => 'datetime',
		'location_id' => 'int',
		'user_id' => 'int'
	];

	protected $fillable = [
		'created',
		'modified',
		'ip',
		'first_name',
		'last_name',
		'id_number',
		'birth_date',
		'status_code',
		'status',
		'result',
		'data',
		'location_id',
		'user_id',
		'id_country',
		'birth_number'
	];

	public function locations_location()
	{
		return $this->belongsTo(LocationsLocation::class, 'location_id');
	}

	public function users_user()
	{
		return $this->belongsTo(UsersUser::class, 'user_id');
	}
}
