<?php
declare(strict_types=1);

namespace App\Models\CRM;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * CrmPermission
 *
 * @property int $id
 * @property string $name
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\CRM\CrmRole[] $roles
 * @property-read int|null $roles_count
 * @method static \Illuminate\Database\Eloquent\Builder|CrmPermission newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CrmPermission newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CrmPermission query()
 * @method static \Illuminate\Database\Eloquent\Builder|CrmPermission whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmPermission whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmPermission whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmPermission whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class CrmPermission extends Model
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
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(CrmRole::class,'crm_roles_permissions');
    }
}
