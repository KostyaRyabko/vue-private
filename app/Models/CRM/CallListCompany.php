<?php

namespace App\Models\CRM;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\CRM\CallListCompany
 *
 * @property int $id
 * @property int $company_id
 * @property int $call_list_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|CallListCompany newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CallListCompany newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CallListCompany query()
 * @method static \Illuminate\Database\Eloquent\Builder|CallListCompany whereCallListId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CallListCompany whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CallListCompany whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CallListCompany whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CallListCompany whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class CallListCompany extends Model
{
    use HasFactory;

    /**
     * @var string
     */
    public $table = 'crm_call_list_companies';

    /**
     * @var string[]
     */
    protected $fillable = [
        'company_id',
        'call_list_id',
    ];
}
