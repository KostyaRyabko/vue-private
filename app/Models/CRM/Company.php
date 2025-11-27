<?php

namespace App\Models\CRM;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Collection;

/**
 * App\Models\CRM\Company
 *
 * @property int $id
 * @property string $name
 * @property int|null $status_id
 * @property int|null $custom_status_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $org_number
 * @property string|null $phone
 * @property string|null $date_register
 * @property string|null $owner_name
 * @property string|null $utd_adress
 * @property string|null $postnr_utd_adress
 * @property string|null $postort_utd_adress
 * @property string|null $besoksadress
 * @property string|null $bes_postnr
 * @property string|null $bes_postort
 * @property string|null $profit_before_tax
 * @property string|null $vat_number
 * @property int $in_progress
 * @property int $in_customer
 * @property string|null $email
 * @property string|null $fakturamail
 * @property string|null $comment
 * @property int|null $min_amount_of_workers
 * @property int|null $max_amount_of_workers
 * @property int|null $min_revenue
 * @property int|null $max_revenue
 * @property string|null $deleted_at
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\CRM\CallList[] $callList
 * @property-read int|null $call_list_count
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\CRM\CrmComments[] $comments
 * @property-read int|null $comments_count
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\CRM\Contact[] $contacts
 * @property-read int|null $contacts_count
 * @property-read \App\Models\CRM\Status|null $customStatus
 * @property-read \App\Models\CRM\CrmCustomer|null $customer
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\CRM\CrmFiles[] $files
 * @property-read int|null $files_count
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\CRM\CrmComments[] $lastStatus
 * @property-read int|null $last_status_count
 * @property-read \Illuminate\Database\Eloquent\Collection|User[] $sellers
 * @property-read int|null $sellers_count
 * @property-read \App\Models\CRM\Status|null $status
 * @method static Builder|Company newModelQuery()
 * @method static Builder|Company newQuery()
 * @method static Builder|Company query()
 * @method static Builder|Company whereBesPostnr($value)
 * @method static Builder|Company whereBesPostort($value)
 * @method static Builder|Company whereBesoksadress($value)
 * @method static Builder|Company whereCreatedAt($value)
 * @method static Builder|Company whereCustomStatusId($value)
 * @method static Builder|Company whereDateRegister($value)
 * @method static Builder|Company whereEmail($value)
 * @method static Builder|Company whereFakturamail($value)
 * @method static Builder|Company whereId($value)
 * @method static Builder|Company whereInCustomer($value)
 * @method static Builder|Company whereInProgress($value)
 * @method static Builder|Company whereMaxAmountOfWorkers($value)
 * @method static Builder|Company whereMaxRevenue($value)
 * @method static Builder|Company whereMinAmountOfWorkers($value)
 * @method static Builder|Company whereMinRevenue($value)
 * @method static Builder|Company whereName($value)
 * @method static Builder|Company whereOrgNumber($value)
 * @method static Builder|Company whereOwnerName($value)
 * @method static Builder|Company wherePhone($value)
 * @method static Builder|Company wherePostnrUtdAdress($value)
 * @method static Builder|Company wherePostortUtdAdress($value)
 * @method static Builder|Company whereProfitBeforeTax($value)
 * @method static Builder|Company whereStatusId($value)
 * @method static Builder|Company whereUpdatedAt($value)
 * @method static Builder|Company whereUtdAdress($value)
 * @method static Builder|Company wherePage($value)
 * @mixin \Eloquent
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\CRM\CrmTodo[] $todos
 * @property-read int|null $todos_count
 * @method static Builder|Company whereComment($value)
 * @method static Builder|Company whereVatNumber($value)
 */
class Company extends Model
{
    use HasFactory;

    /**
     * @var string
     */
    public $table = 'crm_companies';

    /**
     * @var string[]
     */
    public $fillable = [
        'name',
        'status_id',
        'custom_status_id',
        'org_number',
        'phone',
        'date_register',
        'owner_name',
        'utd_adress',
        'postnr_utd_adress',
        'postort_utd_adress',
        'besoksadress',
        'bes_postnr',
        'bes_postort',
        'profit_before_tax',
        'in_progress',
        'in_customer',
        'email',
        'min_amount_of_workers',
        'max_amount_of_workers',
        'min_revenue',
        'max_revenue',
        'fakturamail',
        'extra_fakturamail',
        'vat_number',
        'discount_group_id',
        'comment',
        'deleted_at',
    ];


    /**
     * @return HasOne
     */
    public function customer(): HasOne
    {
        return $this->hasOne(CrmCustomer::class, 'company_id', 'id');
    }

    /**
     * @return HasMany
     */
    public function contacts(): HasMany
    {
        return $this->hasMany(Contact::class, 'company_id', 'id');
    }

    /**
     * @return HasMany
     */
    public function todos(): HasMany
    {
        return $this->hasMany(CrmTodo::class);
    }

    /**
     * @return BelongsTo
     */
    public function status(): BelongsTo
    {
        return $this->belongsTo(Status::class, 'custom_status_id', 'id');
    }

    /**
     * @return BelongsToMany
     */
    public function comments(): BelongsToMany
    {
        return $this->belongsToMany(CrmComments::class, 'crm_company_crm_comments', 'company_id', 'comment_id')->withTimestamps()->orderBy('id', 'desc');
    }

    /**
     * @return BelongsToMany
     */
    public function lastStatus(): BelongsToMany
    {
        return $this->belongsToMany(CrmComments::class, 'crm_company_crm_comments', 'company_id', 'comment_id')->withTimestamps()->orderBy('id', 'desc')->limit(1);
    }

    /**
     * @return BelongsToMany
     */
    public function files(): BelongsToMany
    {
        return $this->belongsToMany(CrmFiles::class, 'crm_company_crm_files', 'company_id', 'file_id')->withTimestamps();
    }

    /**
     * @return BelongsTo
     */
    public function customStatus(): BelongsTo
    {
        return $this->belongsTo(Status::class);
    }

    /**
     * @return BelongsToMany
     */
    public function callList(): BelongsToMany
    {
        return $this->belongsToMany(CallList::class, 'crm_call_list_companies', 'company_id', 'call_list_id',);
    }

    public function tagsByCompany() {
        return $this->belongsToMany(CompanyTags::class, 'crm_company_tags_relation', 'company_id', 'tag_id');
    }

    /**
     * @return BelongsToMany
     */
    public function sellers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'crm_user_companies', 'company_id', 'user_id')->withPivot('is_primary');
    }

    /**
     * @param $id_company
     * @return Collection
     */
    public static function getAttachedSellers($id_company): Collection
    {
        $CrmUserCompanies = CrmUserCompanies::where('company_id', $id_company)->get()->toArray();
        $users = User::whereIn('id', array_column($CrmUserCompanies, 'user_id'))->get();

        foreach ($users as $user) {
            foreach ($CrmUserCompanies as $relationships) {
                if ($relationships['user_id'] === $user->id) {
                    $user->is_primary = $relationships['is_primary'];
                }
            }
        }

        return $users;
    }

    /**
     * @param $filter
     * @param null $ids
     * @param bool $not_assign
     * @return Builder
     */
    public static function filterCompany($filter, $ids = null, $not_assign = null): Builder
    {
        $selectCompany = [
            'id',
            'name',
            'status_id',
            'custom_status_id',
            'org_number',
            'phone',
            'date_register',
            'owner_name',
            'utd_adress',
            'postnr_utd_adress',
            'postort_utd_adress',
            'besoksadress',
            'bes_postnr',
            'bes_postort',
            'profit_before_tax',
            'in_progress',
            'in_customer',
            'email',
            'min_amount_of_workers',
            'max_amount_of_workers',
            'min_revenue',
            'max_revenue',
            'vat_number',
        ];

        $query = self::select($selectCompany);

        $query->whereNull('deleted_at');
        if (isset($filter['org_number']) && $filter['org_number'] !== null) {
            /** @var Company $query */
            $query->whereOrgNumber($filter['org_number']);
        }

        if (isset($filter['page']) && $filter['page'] !== null) {
            /** @var Company $query */
            $query->wherePage($filter['page']);
        }

        if (isset($filter['name']) && $filter['name'] !== null) {
            /** @var Company $query */
            $query->whereName($filter['name']);
        }

        if (isset($filter['name_company']) && $filter['name_company'] !== null) {
            /** @var Company $query */
            $query->whereName($filter['name_company']);
        }

        if (isset($filter['phone']) && $filter['phone'] !== null) {
            /** @var Company $query */
            $query->wherePhone($filter['phone']);
        }

        if (isset($filter['date_register']) && $filter['date_register'] !== null) {
            /** @var Company $query */
            $query->whereDateRegister($filter['date_register']);
        }

        if (isset($filter['besoksadress']) && $filter['besoksadress'] !== null) {
            /** @var Company $query */
            $query->whereBesoksadress($filter['besoksadress']);
        }

        if (isset($filter['bes_postnr']) && $filter['bes_postnr'] !== null) {
            /** @var Company $query */
            $query->whereBesPostnr($filter['bes_postnr']);
        }

        if (isset($filter['bes_postort']) && $filter['bes_postort'] !== null) {
            /** @var Company $query */
            $query->whereBesPostort($filter['bes_postort']);
        }

        if (isset($filter['min_antal_anstallda']) && $filter['min_antal_anstallda'] !== null) {
            /** @var Company $query */
            $query->whereMinAmountOfWorkers((int)$filter['min_antal_anstallda']);
        }

        if (isset($filter['max_antal_anstallda']) && $filter['max_antal_anstallda'] !== null) {
            /** @var Company $query */
            $query->whereMaxAmountOfWorkers($filter['max_antal_anstallda']);
        }

        if (isset($filter['min_revenue']) && $filter['min_revenue'] !== null) {
            /** @var Company $query */
            $query->whereMinRevenue($filter['min_revenue']);
        }

        if (isset($filter['max_revenue']) && $filter['max_revenue'] !== null) {
            /** @var Company $query */
            $query->whereMaxRevenue($filter['max_revenue']);
        }

        if (isset($filter['min_profit_before_tax']) && $filter['min_profit_before_tax'] !== null || isset($filter['max_profit_before_tax']) && $filter['max_profit_before_tax'] !== null) {
            /** @var Company $query */
            $query->whereProfitBeforeTax($filter['min_profit_before_tax'], $filter['max_profit_before_tax']);
        }

        $query->orderBy('name', 'asc');

        /** @var Builder $query */
        if ($ids !== null && !$not_assign) {
            $result = $query->whereIn('id', $ids ?? [])->groupBy('id');
        } else {
            $result = $query->groupBy('id');
        }

        if ($not_assign) {
            $result = $query->whereNotIn('id', $ids ?? [])->groupBy('id');
        }

        return $result;
    }

    /**
     * @param $query
     * @param $searchItem
     * @return Builder
     */
    public function scopeWhereOrgNumber($query, $searchItem): Builder
    {
        $where = [['org_number', 'like', '%' . $searchItem . '%']];

        /**
         * @var Builder $query
         */
        return $query->where($where);
    }

    /**
     * @param $query
     * @param $searchItem
     * @return Builder
     */
    public function scopeWherePage($query, $searchItem): Builder
    {
        $where = [[$searchItem, 1]];

        /**
         * @var Builder $query
         */
        return $query->where($where);
    }

    /**
     * @param $query
     * @param $searchItem
     * @return Builder
     */
    public function scopeWhereName($query, $searchItem): Builder
    {
        $where = [['name', 'like', '%' . $searchItem . '%']];

        /**
         * @var Builder $query
         */
        return $query->where($where);
    }

    /**
     * @param $query
     * @param $searchItem
     * @return Builder
     */
    public function scopeWhereBesoksadress($query, $searchItem): Builder
    {
        $where = [['besoksadress', 'like', '%' . $searchItem . '%']];

        /**
         * @var Builder $query
         */
        return $query->where($where);
    }

    /**
     * @param $query
     * @param $searchItem
     * @return Builder
     */
    public function scopeWhereBesPostort($query, $searchItem): Builder
    {
        $where = [['bes_postort', 'like', '%' . $searchItem . '%']];

        /**
         * @var Builder $query
         */
        return $query->where($where);
    }

    /**
     * @param $query
     * @param $searchItem
     * @return Builder
     */
    public function scopeWhereMinAmountOfWorkers($query, $searchItem): Builder
    {
        $where = [['min_amount_of_workers', '>=', $searchItem]];

        /**
         * @var Builder $query
         */
        return $query->where($where);
    }

    /**
     * @param $query
     * @param $searchItem
     * @return Builder
     */
    public function scopeWhereMAxAmountOfWorkers($query, $searchItem): Builder
    {
        /**
         * @var Builder $query
         */
        return $query->where('max_amount_of_workers', '<=', $searchItem);
    }

    /**
     * @param $query
     * @param $searchItem
     * @return Builder
     */
    public function scopeWhereMinRevenue($query, $searchItem): Builder
    {
        $where = [['min_revenue', '>=', $searchItem]];

        /**
         * @var Builder $query
         */
        return $query->where($where);
    }

    /**
     * @param $query
     * @param $searchItem
     * @return Builder
     */
    public function scopeWhereMaxRevenue($query, $searchItem): Builder
    {
        $where = [['max_revenue', '<=', $searchItem]];

        /**
         * @var Builder $query
         */
        return $query->where($where);
    }

    /**
     * @param $query
     * @param $searchItem
     * @return Builder
     */
    public function scopeWherePhone($query, $searchItem): Builder
    {
        $where = [['phone', 'like', '%' . $searchItem . '%']];

        /**
         * @var Builder $query
         */
        return $query->where($where);
    }

    /**
     * @param $query
     * @param $searchItem
     * @return Builder
     */
    public function scopeWhereDateRegister($query, $searchItem): Builder
    {
        $where = [['date_register', 'like', '%' . $searchItem . '%']];

        /**
         * @var Builder $query
         */
        return $query->where($where);
    }

    /**
     * @param $query
     * @param $searchItem
     * @return Builder
     */
    public function scopeWhereBesPostnr($query, $searchItem): Builder
    {
        $where = [['bes_postnr', 'like', '%' . $searchItem . '%']];

        /**
         * @var Builder $query
         */
        return $query->where($where);
    }

    /**
     * @param $query
     * @param $searchMinItem
     * @param $searchMaxItem
     * @return Builder
     */
    public function scopeWhereProfitBeforeTax($query, $searchMinItem, $searchMaxItem): Builder
    {
        $where = [['profit_before_tax', [$searchMinItem, $searchMaxItem]]];

        /**
         * @var Builder $query
         */
        return $query->whereBetween('profit_before_tax', [$searchMinItem, $searchMaxItem]);
    }

    /**
     * @param $name
     * @return static|null
     */
    public static function firstCompanyByName($name): ?self
    {
        return self::where('name', '=', $name)->first();
    }

    public function getPrimaryContactInitials($fullName = false)
    {
        $primaryUserCompany = CrmUserCompanies::where('company_id', $this->id)
            ->where('is_primary', 1)->first();
        $primarySeller = User::find($primaryUserCompany->user_id ?? 0);
        $primaryName = null;
        if ($primarySeller && $primarySeller->name) {
            $primaryName = $primarySeller->name;
            if (!$fullName) {
                $initials = explode(' ', $primaryName);
                $primaryName =
                    mb_substr($initials[0], 0, 2)
                    . '. '
                    . (isset($initials[1]) ? mb_substr($initials[1], 0, 2) . '.' : '');
            } else {
                if (mb_strlen($primaryName) > 50) {
                    $primaryName = trim(mb_substr($primaryName, 0, 50)) . '...';
                }
            }
        }
        return $primaryName;
    }

}
