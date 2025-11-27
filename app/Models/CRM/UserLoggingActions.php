<?php
declare(strict_types=1);

namespace App\Models\CRM;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * UserLoggingActions
 *
 * @method static \Illuminate\Database\Eloquent\Builder|UserLoggingActions newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|UserLoggingActions newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|UserLoggingActions query()
 * @mixin \Eloquent
 * @property int $id
 * @property string|null $user
 * @property string|null $entity
 * @property string|null $field_name
 * @property string|null $original_state
 * @property string|null $changes_state
 * @property string|null $action
 * @property int $entity_id
 * @property string|null $comment
 * @property string|null $identity
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $contact_name
 * @method static \Illuminate\Database\Eloquent\Builder|UserLoggingActions whereAction($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserLoggingActions whereChangesState($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserLoggingActions whereComment($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserLoggingActions whereContactName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserLoggingActions whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserLoggingActions whereEntity($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserLoggingActions whereEntityId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserLoggingActions whereFieldName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserLoggingActions whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserLoggingActions whereIdentity($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserLoggingActions whereOriginalState($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserLoggingActions whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserLoggingActions whereUser($value)
 */
class UserLoggingActions extends Model
{
    use HasFactory;

    public $table = 'user_logging_actions';

    protected $fillable = [
        'user',
        'entity',
        'field_name',
        'original_state',
        'changes_state',
        'entity_id',
        'action',
        'comment',
        'identity',
        'contact_name',
    ];

}
