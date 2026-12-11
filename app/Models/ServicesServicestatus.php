<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use App\Traits\LogsDjangoAdminAction;

/**
 * Class ServicesServicestatus
 * 
 * @property int $id
 * @property string $name
 * @property bool $ended
 * @property bool $visible
 * @property string $full_name
 * 
 * @property Collection|ServicesService[] $services_services
 *
 * @package App\Models
 */
class ServicesServicestatus extends Model
{
    use LogsDjangoAdminAction;
	protected $table = 'services_servicestatus';
	public $timestamps = false;

	protected $casts = [
		'ended' => 'bool',
		'visible' => 'bool'
	];

	protected $fillable = [
		'name',
		'ended',
		'visible',
		'full_name'
	];

	public function services_services()
	{
		return $this->hasMany(ServicesService::class, 'service_status_id');
	}
}
