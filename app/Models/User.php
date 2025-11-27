<?php

namespace App\Models;

use App\Models\CRM\Company;
use App\Models\CRM\CrmPermission;
use App\Models\CRM\CrmRole;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * App\Models\User
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection|\Illuminate\Notifications\DatabaseNotification[] $notifications
 * @property-read int|null $notifications_count
 * @method static \Database\Factories\UserFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|User query()
 * @method static \Illuminate\Database\Eloquent\Builder|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereUpdatedAt($value)
 * @mixin \Eloquent
 * @property int|null $primary_id
 * @property string|null $phone
 * @property string|null $roles
 * @property int|null $default_lager
 * @property string|null $default_lager_name
 * @property string|null $auth_token
 * @property int|null $is_superadmin
 * @property string|null $deleted_at
 * @method static \Illuminate\Database\Eloquent\Builder|User whereAuthToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereDefaultLager($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereDefaultLagerName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereIsSuperadmin($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User wherePrimaryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereRoles($value)
 * @property int|null $access_to_ws
 * @property-read \Illuminate\Database\Eloquent\Collection|CrmPermission[] $permissionsForUser
 * @property-read int|null $permissions_for_user_count
 * @property-read \Illuminate\Database\Eloquent\Collection|CrmRole[] $rolesForUser
 * @property-read int|null $roles_for_user_count
 * @property-read \Illuminate\Database\Eloquent\Collection|Company[] $userCompanies
 * @property-read int|null $user_companies_count
 * @method static \Illuminate\Database\Eloquent\Builder|User whereAccessToWs($value)
 */
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    public $fillable = [
        'name',
        'primary_id',
        'email',
        'password',
        'phone',
        'roles',
        'default_lager',
        'default_lager_name',
        'is_superadmin',
        'auth_token',
        'deleted_at',
        'access_to_ws',
        'color'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * @return BelongsToMany
     */
    public function rolesForUser(): BelongsToMany
    {
        return $this->belongsToMany(CrmRole::class,'crm_users_roles');
    }

    /**
     * @return BelongsToMany
     */
    public function permissionsForUser(): BelongsToMany
    {
        return $this->belongsToMany(CrmPermission::class,'crm_users_permissions');
    }

    /**
     * @return BelongsToMany
     */
    public function userCompanies(): BelongsToMany
    {
        return $this->belongsToMany(Company::class, 'crm_user_companies')->orderBy('name');
    }
}
