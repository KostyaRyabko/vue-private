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
 * @method static \Illuminate\Database\Eloquent\Builder|CrmTodoUsers newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CrmTodoUsers newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CrmTodoUsers query()
 * @method static \Illuminate\Database\Eloquent\Builder|CrmTodoUsers whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmTodoUsers whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmTodoUsers whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmTodoUsers whereIsPrimary($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmTodoUsers whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmTodoUsers whereUserId($value)
 * @mixin \Eloquent
 * @property int $todo_id
 * @property string|null $invite_status
 * @property string|null $status_done
 * @method static \Illuminate\Database\Eloquent\Builder|CrmTodoUsers whereInviteStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmTodoUsers whereStatusDone($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmTodoUsers whereTodoId($value)
 */
class CrmTodoUsers extends Model
{
    use HasFactory;

    public $table = 'crm_todo_crm_users';

    protected $fillable = [
        'todo_id',
        'user_id',
        'invite_status',
        'status_done',
    ];
}
