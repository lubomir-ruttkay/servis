<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class MapsMap
 * 
 * @property int $id
 * @property string $name
 * 
 * @property Collection|MapsMapGroup[] $maps_map_groups
 *
 * @package App\Models
 */
class MapsMap extends Model
{
	protected $table = 'maps_map';
	public $timestamps = false;

	protected $fillable = [
		'name'
	];

	public function maps_map_groups()
	{
		return $this->hasMany(MapsMapGroup::class, 'map_id');
	}

	// Príklad doplnenia do modelu mapy (prispôsob podľa stĺpcov tabuľky maps_map):
	public function __toString(): string
	{
		return (string) $this->name;
	}

	public function getActiveServices()
	{
		return \App\Models\ServicesService::query()
			->where('ended', false)
			->whereHas('locations_location', function ($q) {
				$q->where('ended', false)
				->whereNotNull('lat')
				->whereNotNull('lng');
			})
			->with([
				'devices_device.devices_devicetype',
				'locations_location',
				'services_servicestatus',
			])
			->orderByDesc('created')
			->get();
	}	
}
