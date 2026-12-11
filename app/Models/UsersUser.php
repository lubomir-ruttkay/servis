<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Filament\Models\Contracts\HasName;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

use App\Traits\LogsDjangoAdminAction;

/**
 * Class UsersUser
 * 
 * @property int $id
 * @property string $password
 * @property Carbon|null $last_login
 * @property bool $is_superuser
 * @property string $username
 * @property string $first_name
 * @property string $last_name
 * @property string $email
 * @property bool $is_staff
 * @property bool $is_active
 * @property Carbon $date_joined
 * @property string $phone
 * @property bool $is_leader
 * @property bool $is_reporter
 * @property bool $is_service
 * 
 * @property Collection|CoreFaqmessage[] $core_faqmessages
 * @property Collection|HistoryServicehistory[] $history_servicehistories
 * @property Collection|UsersUserGroup[] $users_user_groups
 * @property Collection|ServicesService[] $services_services
 * @property Collection|DjangoAdminLog[] $django_admin_logs
 * @property Collection|HistoryDevicehistory[] $history_devicehistories
 * @property Collection|RvoAmlcheck[] $rvo_amlchecks
 * @property Collection|HistoryLocationhistory[] $history_locationhistories
 * @property Collection|RvoRvocheck[] $rvo_rvochecks
 * @property Collection|ServicesServicedoc[] $services_servicedocs
 * @property Collection|UsersGroupUser[] $users_group_users
 * @property Collection|UsersUserLocation[] $users_user_locations
 * @property Collection|UsersUserUserPermission[] $users_user_user_permissions
 *
 * @package App\Models
 */

class UsersUser extends Authenticatable implements FilamentUser, HasName
{
    use LogsDjangoAdminAction;
	protected $table = 'users_user';
	public $timestamps = false;

	protected $casts = [
		'last_login' => 'datetime',
		'is_superuser' => 'bool',
		'is_staff' => 'bool',
		'is_active' => 'bool',
		'date_joined' => 'datetime',
		'is_leader' => 'bool',
		'is_reporter' => 'bool',
		'is_service' => 'bool'
	];

	protected $hidden = [
		'password'
	];

	protected $fillable = [
		'password',
		'last_login',
		'is_superuser',
		'username',
		'first_name',
		'last_name',
		'email',
		'is_staff',
		'is_active',
		'date_joined',
		'phone',
		'is_leader',
		'is_reporter',
		'is_service'
	];

	public function core_faqmessages()
	{
		return $this->hasMany(CoreFaqmessage::class, 'user_id');
	}

	public function history_servicehistories()
	{
		return $this->hasMany(HistoryServicehistory::class, 'user_id');
	}

	public function users_user_groups()
	{
		return $this->hasMany(UsersUserGroup::class, 'user_id');
	}

	public function services_services()
	{
		return $this->hasMany(ServicesService::class, 'creator_id');
	}

	public function django_admin_logs()
	{
		return $this->hasMany(DjangoAdminLog::class, 'user_id');
	}

	public function history_devicehistories()
	{
		return $this->hasMany(HistoryDevicehistory::class, 'user_id');
	}

	public function rvo_amlchecks()
	{
		return $this->hasMany(RvoAmlcheck::class, 'user_id');
	}

	public function history_locationhistories()
	{
		return $this->hasMany(HistoryLocationhistory::class, 'user_id');
	}

	public function rvo_rvochecks()
	{
		return $this->hasMany(RvoRvocheck::class, 'user_id');
	}

	public function services_servicedocs()
	{
		return $this->hasMany(ServicesServicedoc::class, 'ended_by_id');
	}

	public function users_group_users()
	{
		return $this->hasMany(UsersGroupUser::class, 'user_id');
	}

	public function users_user_locations()
	{
		return $this->hasMany(UsersUserLocation::class, 'user_id');
	}

	public function users_user_user_permissions()
	{
		return $this->hasMany(UsersUserUserPermission::class, 'user_id');
	}

	public function __toString(): string
    {
        $fullName = trim("{$this->first_name} {$this->last_name}");
        return $fullName !== '' ? $fullName : (string) $this->username;
    }

    public function locations()
    {
        return $this->belongsToMany(
            LocationsLocation::class,
            'users_user_locations',
            'user_id',
            'location_id'
        );
    }

    public function assignedServices()
    {
        return $this->hasMany(ServicesService::class, 'user_id');
    }

    public function getMyActiveServices()
    {
        return $this->assignedServices()
            ->where('ended', false)
            ->with(['devices_device.devices_devicetype', 'locations_location.locations_operator', 'services_servicestatus', 'assignedUser'])
            ->orderByDesc('created')
            ->get();
    }

    public function getMyEndedServices()
    {
        return $this->assignedServices()
            ->where('ended', true)
            ->with(['devices_device.devices_devicetype', 'locations_location.locations_operator', 'services_servicestatus', 'assignedUser'])
            ->orderByDesc('created')
            ->limit(100)
            ->get();
    }

    public function docs()
    {
        return $this->hasMany(ServicesServicedoc::class, 'user_id')
            ->with(['services.devices_device.devices_devicetype'])
            ->orderByDesc('created');
    }	

	public function canAccessPanel(Panel $panel): bool
    {
        return (bool) $this->is_superuser && (bool) $this->is_active;
    }

	public function getFilamentName(): string
    {
        $fullName = trim("{$this->first_name} {$this->last_name}");

        if ($fullName !== '') {
            return $fullName;
        }

        if (!empty($this->username)) {
            return (string) $this->username;
        }

        return "User #{$this->id}";
    }
	protected function firstName(): Attribute
	{
		return Attribute::make(
			set: fn (?string $value): string => $value ?? '',
		);
	}

	protected function lastName(): Attribute
	{
		return Attribute::make(
			set: fn (?string $value): string => $value ?? '',
		);
	}

	protected function email(): Attribute
	{
		return Attribute::make(
			set: fn (?string $value): string => $value ?? '',
		);
	}

	protected function phone(): Attribute
	{
		return Attribute::make(
			set: fn (?string $value): string => $value ?? '',
		);
	}
	
}
