<?php
declare(strict_types=1);

namespace App\Models\CRM;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * CrmUserCompanies
 *
 * @property int $id
 * @property int $company_id
 * @property int $user_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property int $is_primary
 * @method static \Illuminate\Database\Eloquent\Builder|CrmUserCompanies newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CrmUserCompanies newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CrmUserCompanies query()
 * @method static \Illuminate\Database\Eloquent\Builder|CrmUserCompanies whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmUserCompanies whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmUserCompanies whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmUserCompanies whereIsPrimary($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmUserCompanies whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmUserCompanies whereUserId($value)
 * @mixin \Eloquent
 */
class CrmUserCompanies extends Model
{
    use HasFactory;

    public $table = 'crm_user_companies';

    protected $fillable = [
        'company_id',
        'user_id',
        'is_primary',
    ];

    /**
     * @param int $userId
     * @param int $companyId
     * @return bool
     */
    public static function isAssignedUser(int $userId, int $companyId): bool
    {
        return self::whereUserId($userId)->whereCompanyId($companyId)->exists();
    }
}
