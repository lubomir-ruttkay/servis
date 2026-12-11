<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\LogsDjangoAdminAction;

/**
 * Class ServicesRepairpart
 * 
 * @property int $id
 * @property string $name
 * @property int|null $ks
 * @property int|null $service_id
 * 
 * @property ServicesService|null $services_service
 *
 * @package App\Models
 */
class ServicesRepairpart extends Model
{
    use LogsDjangoAdminAction;
	protected $table = 'services_repairpart';
	public $timestamps = false;

	protected $casts = [
		'ks' => 'int',
		'service_id' => 'int'
	];

	protected $fillable = [
		'name',
		'ks',
		'service_id'
	];

	public function services_service()
	{
		return $this->belongsTo(ServicesService::class, 'service_id');
	}
}
