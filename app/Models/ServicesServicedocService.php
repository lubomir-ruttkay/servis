<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class ServicesServicedocService
 * 
 * @property int $id
 * @property int $servicedoc_id
 * @property int $service_id
 * 
 * @property ServicesServicedoc $services_servicedoc
 * @property ServicesService $services_service
 *
 * @package App\Models
 */
class ServicesServicedocService extends Model
{
	protected $table = 'services_servicedoc_services';
	public $timestamps = false;

	protected $casts = [
		'servicedoc_id' => 'int',
		'service_id' => 'int'
	];

	protected $fillable = [
		'servicedoc_id',
		'service_id'
	];

	public function services_servicedoc()
	{
		return $this->belongsTo(ServicesServicedoc::class, 'servicedoc_id');
	}

	public function services_service()
	{
		return $this->belongsTo(ServicesService::class, 'service_id');
	}
}
