<?php
declare(strict_types=1);

namespace App\Models\CRM;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * CrmRole
 *
 * @property int $id
 * @property string $name
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\CRM\CrmPermission[] $permissions
 * @property-read int|null $permissions_count
 * @method static \Illuminate\Database\Eloquent\Builder|CrmRole newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CrmRole newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CrmRole query()
 * @method static \Illuminate\Database\Eloquent\Builder|CrmRole whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmRole whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmRole whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmRole whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class CrmRole extends Model
{
    use HasFactory;

    /**
     * @var string[]
     */
    protected $fillable = [
        'name'
    ];

    /**
     * @return BelongsToMany
     */
    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(CrmPermission::class,'crm_roles_permissions');
    }
}
