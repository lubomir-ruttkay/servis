<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use App\Traits\LogsDjangoAdminAction;

/**
 * Class RvoRvocheck
 * 
 * @property int $id
 * @property Carbon $created
 * @property Carbon $modified
 * @property string|null $ip
 * @property string $first_name
 * @property string $last_name
 * @property string|null $birth_number
 * @property Carbon|null $birth_date
 * @property string|null $status
 * @property string|null $data
 * @property int $location_id
 * @property int $user_id
 * @property string|null $status_code
 * @property string|null $result
 * @property string|null $id_number
 * @property string|null $id_country
 * 
 * @property LocationsLocation $locations_location
 * @property UsersUser $users_user
 *
 * @package App\Models
 */
class RvoRvocheck extends Model
{
    use LogsDjangoAdminAction;
	protected $table = 'rvo_rvocheck';
	public $timestamps = true;
	const CREATED_AT = 'created';
	const UPDATED_AT = 'modified';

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
		'birth_number',
		'birth_date',
		'status',
		'data',
		'location_id',
		'user_id',
		'status_code',
		'result',
		'id_number',
		'id_country'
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
