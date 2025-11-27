<?php

namespace App\Models\CRM;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * App\Models\CRM\Status
 *
 * @property int $id
 * @property string $name
 * @property int $is_custom
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\CRM\Company[] $companies
 * @property-read int|null $companies_count
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\CRM\Company[] $companiesByCustomStatus
 * @property-read int|null $companies_by_custom_status_count
 * @mixin \Eloquent
 * @property string|null $color
 * @property string|null $trash
 * @property int|null $required_status
 * @property int|null $status_in_progress
 * @property int|null $status_in_customer
 */
class ShopMessages extends Model
{
    use HasFactory;

    /**
     * @var string
     */
    public $table = 'crm_shop_messages';

    /**
     * @var string[]
     */
    protected $fillable = [
        'id',
        'name',
        'is_custom',
        'color',
        'sort_order',
        'status'
    ];
}
