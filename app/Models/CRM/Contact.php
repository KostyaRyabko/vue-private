<?php

namespace App\Models\CRM;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * App\Models\CRM\Contact
 *
 * @property int $id
 * @property int $company_id
 * @property string $name
 * @property string $phone_number
 * @property string|null $email
 * @property int $type
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\CRM\Company $company
 * @method static \Illuminate\Database\Eloquent\Builder|Contact newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Contact newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Contact query()
 * @method static \Illuminate\Database\Eloquent\Builder|Contact whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Contact whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Contact whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Contact whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Contact whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Contact whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Contact wherePhoneNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Contact whereUpdatedAt($value)
 * @mixin \Eloquent
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @method static \Illuminate\Database\Query\Builder|Contact onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|Contact whereDeletedAt($value)
 * @method static \Illuminate\Database\Query\Builder|Contact withTrashed()
 * @method static \Illuminate\Database\Query\Builder|Contact withoutTrashed()
 * @property int|null $primary_id
 * @property int $has_account
 * @property int $store_admin
 * @property int $account_type
 * @property int|null $status_id
 * @property-read Collection|\App\Models\CRM\CrmComments[] $comments
 * @property-read Collection|\App\Models\CRM\CrmComments[] $commentsBySeller
 * @property-read int|null $comments_count
 * @property-read Collection|\App\Models\CRM\CrmFiles[] $files
 * @property-read int|null $files_count
 * @property-read \App\Models\CRM\Status|null $status
 * @method static \Illuminate\Database\Eloquent\Builder|Contact whereHasAccount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Contact wherePrimaryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Contact whereStatusId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Contact whereStoreAdmin($value)
 * @property-read Collection|\App\Models\CRM\CrmTodo[] $todos
 * @property-read int|null $todos_count
 */
class Contact extends Model
{
    use HasFactory, SoftDeletes;

    public const TYPE_OTHER = 0;
    public const TYPE_PRIMARY = 1;
    public const TYPE_ECONOMY = 2;

    public const ADMIN_ACCOUNT = 1;

    public static function listTitles()
    {
        return [
            1 => 'ceoOwner',
            2 => 'finance',
            3 => 'chiefOfProject',
            4 => 'supervisor',
            5 => 'siteManager',
            6 => 'foremanCarpenter',
            7 => 'purchasingCalculation',
            8 => 'csrManager',
            9 => 'projectManager',
            0 => 'other',
        ];
    }

    public static function listUserRoles()
    {
        return [
            'no_account' => 'No account',
            'buyer_role' => 'Buyer role',
            'user' => 'User',
            'admin' => 'Administrator',
        ];
    }

    public $table = 'crm_contacts';

    protected $fillable = [
        'id',
        'primary_id',
        'company_id',
        'name',
        'phone_number',
        'email',
        'sizes_map',
        'type',
        'deleted_at',
        'has_account',
        'store_admin',
        'account_type',
        'rest_budget',
        'assigned_manager',
        'nominal_budget',
        'budget_group',
        'status_id'
    ];

    /**
     * @return BelongsTo
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    /**
     * @return HasMany
     */
    public function todos(): HasMany
    {
        return $this->hasMany(CrmTodo::class);
    }

    /**
     * @return BelongsToMany
     */
    public function comments(): BelongsToMany
    {
        return $this->belongsToMany(CrmComments::class, 'crm_contact_crm_comments', 'contact_id', 'comment_id')
            ->withTimestamps()
            ->orderBy('id', 'DESC');
    }

    /**
     * @param $user
     * @return Collection
     */
    public function commentsBySeller($user): Collection
    {
        return $this->belongsToMany(CrmComments::class, 'crm_contact_crm_comments', 'contact_id', 'comment_id')
            ->withTimestamps()
            ->orderBy('id', 'DESC')
            ->where('user_name', '=', $user)->get();
    }

    /**
     * @return BelongsTo
     */
    public function status(): BelongsTo
    {
        return $this->belongsTo(Status::class, 'status_id', 'id');
    }

    /**
     * @return BelongsToMany
     */
    public function files(): BelongsToMany
    {
        return $this->belongsToMany(CrmFiles::class, 'crm_contact_crm_files', 'contact_id', 'file_id')->withTimestamps();
    }

}
