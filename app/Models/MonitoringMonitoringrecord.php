<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use App\Traits\LogsDjangoAdminAction;

/**
 * Class MonitoringMonitoringrecord
 * 
 * @property int $id
 * @property Carbon $created
 * @property Carbon $modified
 * @property string|null $uptime
 * @property float $ping
 * @property string|null $pc_model
 * @property string|null $pc_serial
 * @property int $queues_count
 * @property string|null $nxcs_version
 * @property string|null $backup_cashdesk
 * @property string|null $backup_disk
 * @property string|null $backup_flashdisk
 * @property string|null $ups_server_status
 * @property string|null $ups_atm_status
 * @property float $ups_server_temp
 * @property float $ups_atm_temp
 * @property int $location_id
 * @property string|null $hdd_df
 * @property string|null $hdd_raid
 * 
 * @property LocationsLocation $locations_location
 *
 * @package App\Models
 */
class MonitoringMonitoringrecord extends Model
{
    use LogsDjangoAdminAction;
	protected $table = 'monitoring_monitoringrecord';
	public $timestamps = false;

	protected $casts = [
		'created' => 'datetime',
		'modified' => 'datetime',
		'ping' => 'float',
		'queues_count' => 'int',
		'ups_server_temp' => 'float',
		'ups_atm_temp' => 'float',
		'location_id' => 'int'
	];

	protected $fillable = [
		'created',
		'modified',
		'uptime',
		'ping',
		'pc_model',
		'pc_serial',
		'queues_count',
		'nxcs_version',
		'backup_cashdesk',
		'backup_disk',
		'backup_flashdisk',
		'ups_server_status',
		'ups_atm_status',
		'ups_server_temp',
		'ups_atm_temp',
		'location_id',
		'hdd_df',
		'hdd_raid'
	];

	public function locations_location()
	{
		return $this->belongsTo(LocationsLocation::class, 'location_id');
	}

	public function location()
	{
		return $this->belongsTo(LocationsLocation::class, 'location_id');
	}

	public function getStatus(): bool
	{
		if (
			(string) $this->backup_cashdesk !== '0' ||
			(string) $this->backup_disk !== '0' ||
			(string) $this->backup_flashdisk !== '0'
		) {
			return false;
		}

		if (
			(string) $this->ups_server_status !== 'ONLINE' ||
			(string) $this->ups_atm_status !== 'ONLINE'
		) {
			return false;
		}

		if ((string) $this->hdd_raid !== '[UU]') {
			return false;
		}

		return true;
	}

	public function __toString(): string
	{
		$modified = $this->modified ? $this->modified->format('Y-m-d H:i:s') : '';
		return trim("{$modified} {$this->location}");
	}
}
