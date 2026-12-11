<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use App\Traits\LogsDjangoAdminAction;

/**
 * Class HistoryServicehistory
 * 
 * @property int $id
 * @property Carbon $created
 * @property Carbon $modified
 * @property string $action
 * @property string|null $note
 * @property int $service_id
 * @property int|null $user_id
 * @property string|null $ip
 * 
 * @property ServicesService $services_service
 * @property UsersUser|null $users_user
 *
 * @package App\Models
 */
class HistoryServicehistory extends Model
{
    use LogsDjangoAdminAction;
	protected $table = 'history_servicehistory';
	public $timestamps = true;
	const CREATED_AT = 'created';
	const UPDATED_AT = 'modified';

	protected $casts = [
		'created' => 'datetime',
		'modified' => 'datetime',
		'service_id' => 'int',
		'user_id' => 'int'
	];

	protected $fillable = [
		'created',
		'modified',
		'action',
		'note',
		'service_id',
		'user_id',
		'ip'
	];

	public function services_service()
	{
		return $this->belongsTo(ServicesService::class, 'service_id');
	}

	public function users_user()
	{
		return $this->belongsTo(UsersUser::class, 'user_id');
	}
}
