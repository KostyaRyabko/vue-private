<?php
declare(strict_types=1);

namespace App\Models\CRM;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * CrmUserCallLists
 *
 * @property int $id
 * @property int $user_id
 * @property int $call_list_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|CrmUserCallLists newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CrmUserCallLists newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CrmUserCallLists query()
 * @method static \Illuminate\Database\Eloquent\Builder|CrmUserCallLists whereCallListId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmUserCallLists whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmUserCallLists whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmUserCallLists whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmUserCallLists whereUserId($value)
 * @mixin \Eloquent
 */
class CrmUserCallLists extends Model
{
    use HasFactory;

    public $table = 'crm_user_call_lists';

    protected $fillable = [
        'user_id',
        'call_list_id',
    ];

    /**
     * @param int $userId
     * @param array $callListIds
     * @return bool
     */
    public static function isAssignedUser(int $userId, array $callListIds): bool
    {
        return self::whereUserId($userId)->whereIn('call_list_id', $callListIds)->exists();
    }
}
