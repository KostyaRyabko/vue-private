<?php
declare(strict_types=1);

namespace App\Models\CRM;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * CrmTodo
 *
 * @property int $id
 * @property int|null $parent_id
 * @property string|null $header
 * @property string|null $description
 * @property int|null $company_id
 * @property int|null $contact_id
 * @property int|null $repeated_every_day
 * @property int|null $repeated_every_week
 * @property int|null $repeated_every_month
 * @property int|null $repeated_every_year
 * @property int|null $author_task_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $task_date_start
 * @property string|null $task_date_end
 * @property int|null $type_id
 * @property int|null $is_private
 * @property string|null $repeat_from_date
 * @property string|null $repeat_to_date
 * @property mixed|null $exception_date
 * @property string|null $time_done
 * @property string|null $comment_after_done
 * @property string|null $soft_delete
 * @property-read User|null $author
 * @property-read \App\Models\CRM\Company|null $company
 * @property-read \App\Models\CRM\Contact|null $contact
 * @property-read \Illuminate\Database\Eloquent\Collection|User[] $sellers
 * @property-read int|null $sellers_count
 * @property-read \App\Models\CRM\ToDoType|null $type
 * @method static \Illuminate\Database\Eloquent\Builder|CrmTodo newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CrmTodo newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CrmTodo query()
 * @method static \Illuminate\Database\Eloquent\Builder|CrmTodo whereAuthorTaskId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmTodo whereCommentAfterDone($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmTodo whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmTodo whereContactId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmTodo whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmTodo whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmTodo whereExceptionDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmTodo whereHeader($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmTodo whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmTodo whereParentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmTodo whereRepeatFromDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmTodo whereRepeatToDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmTodo whereRepeatedEveryDay($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmTodo whereRepeatedEveryMonth($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmTodo whereRepeatedEveryWeek($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmTodo whereRepeatedEveryYear($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmTodo whereSoftDelete($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmTodo whereTaskDateEnd($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmTodo whereTaskDateStart($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmTodo whereTimeDone($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmTodo whereTypeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmTodo whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class CrmTodo extends Model
{
    use HasFactory;

    public const INVITE_ACCEPT = 'accept';
    public const INVITE_DECLINE = 'decline';

    protected $fillable = [
        'parent_id',
        'header',
        'type_id',
        'description',
        'company_id',
        'contact_id',
        'repeated_every_day',
        'repeated_every_week',
        'repeated_every_month',
        'repeated_every_year',
        'author_task_id',
        'task_date_start',
        'task_date_end',
        'repeat_from_date',
        'repeat_to_date',
        'exception_date',
        'time_done',
        'comment_after_done',
        'soft_delete',
        'is_private',
    ];

    protected $table = 'crm_todo';

    /**
     * @return BelongsToMany
     */
    public function sellers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'crm_todo_crm_users', 'todo_id', 'user_id')
            ->withPivot(['invite_status', 'status_done']);
    }

    /**
     * @return HasOne
     */
    public function company(): HasOne
    {
        return $this->hasOne(Company::class, 'company_id', 'id');
    }

    /**
     * @return BelongsTo
     */
    public function contact(): BelongsTo
    {
        return $this->belongsTo(Contact::class);
    }

    /**
     * @return BelongsTo
     */
    public function type(): BelongsTo
    {
        return $this->belongsTo(ToDoType::class);
    }

    /**
     * @return BelongsTo
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_task_id', 'id');
    }


}
