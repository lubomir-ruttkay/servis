<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use App\Traits\LogsDjangoAdminAction;

/**
 * Class HistoryLocationhistory
 * 
 * @property int $id
 * @property Carbon $created
 * @property Carbon $modified
 * @property string $action
 * @property string|null $note
 * @property string|null $ip
 * @property int $location_id
 * @property int|null $user_id
 * 
 * @property LocationsLocation $locations_location
 * @property UsersUser|null $users_user
 *
 * @package App\Models
 */
class HistoryLocationhistory extends Model
{
    use LogsDjangoAdminAction;
	protected $table = 'history_locationhistory';
	public $timestamps = true;
	const CREATED_AT = 'created';
	const UPDATED_AT = 'modified';

	protected $casts = [
		'created' => 'datetime',
		'modified' => 'datetime',
		'location_id' => 'int',
		'user_id' => 'int'
	];

	protected $fillable = [
		'created',
		'modified',
		'action',
		'note',
		'ip',
		'location_id',
		'user_id'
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
