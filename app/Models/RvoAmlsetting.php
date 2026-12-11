<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use App\Traits\LogsDjangoAdminAction;

/**
 * Class RvoAmlsetting
 * 
 * @property int $id
 * @property Carbon $created
 * @property Carbon $modified
 * @property string $url
 * @property string $api_user
 * @property string $api_user_affiliate
 * @property string|null $api_key
 * @property bool $default
 *
 * @package App\Models
 */
class RvoAmlsetting extends Model
{
    use LogsDjangoAdminAction;
	protected $table = 'rvo_amlsettings';
	public $timestamps = false;

	protected $casts = [
		'created' => 'datetime',
		'modified' => 'datetime',
		'default' => 'bool'
	];

	protected $fillable = [
		'created',
		'modified',
		'url',
		'api_user',
		'api_user_affiliate',
		'api_key',
		'default'
	];
}
