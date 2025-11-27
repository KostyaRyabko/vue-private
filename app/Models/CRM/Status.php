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
 * @method static \Illuminate\Database\Eloquent\Builder|Status newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Status newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Status query()
 * @method static \Illuminate\Database\Eloquent\Builder|Status whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Status whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Status whereIsCustom($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Status whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Status whereUpdatedAt($value)
 * @mixin \Eloquent
 * @property string|null $color
 * @property string|null $trash
 * @method static \Illuminate\Database\Eloquent\Builder|Status whereColor($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Status whereTrash($value)
 * @property int|null $required_status
 * @property int|null $status_in_progress
 * @property int|null $status_in_customer
 * @method static \Illuminate\Database\Eloquent\Builder|Status whereRequiredStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Status whereStatusInCustomer($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Status whereStatusInProgress($value)
 */
class Status extends Model
{
    use HasFactory;

    public const STATUS_IN_PROGRESS = 1;
    public const STATUS_IS_CLIENT = 2;

    /**
     * @var string
     */
    public $table = 'crm_statuses';

    /**
     * @var string[]
     */
    protected $fillable = [
        'name',
        'is_custom',
        'color',
    ];

    /**
     * @return HasMany
     */
    public function companies(): HasMany
    {
        return $this->hasMany(Company::class, 'status_id', 'id');
    }

    /**
     * @return HasMany
     */
    public function companiesByCustomStatus(): HasMany
    {
        return $this->hasMany(Company::class, 'custom_status_id', 'id');
    }
}
