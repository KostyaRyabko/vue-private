<?php
declare(strict_types=1);

namespace App\Models\CRM;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Comments
 *
 * @property int $id
 * @property string|null $entity
 * @property string|null $comment
 * @property string|null $user_name
 * @property string|null $status_name
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\CRM\Status[] $companies
 * @property-read int|null $companies_count
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\CRM\Contact[] $contacts
 * @property-read int|null $contacts_count
 * @method static \Illuminate\Database\Eloquent\Builder|CrmComments newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CrmComments newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CrmComments query()
 * @method static \Illuminate\Database\Eloquent\Builder|CrmComments whereComment($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmComments whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmComments whereEntity($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmComments whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmComments whereStatusName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmComments whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmComments whereUserName($value)
 * @mixin \Eloquent
 */
class CrmComments extends Model
{
    use HasFactory;

    /**
     * @var string
     */
    public $table = 'crm_comments';

    protected $fillable = [
      'entity',
      'comment',
      'user_name',
      'status_name',
    ];

    /**
     * @return BelongsToMany
     */
    public function companies(): BelongsToMany
    {
        return $this->belongsToMany(Status::class, 'crm_company_crm_comments', 'company_id', 'comment_id');
    }

    /**
     * @return BelongsToMany
     */
    public function contacts(): BelongsToMany
    {
        return $this->belongsToMany(Contact::class, 'crm_contact_crm_comments', 'contact_id', 'comment_id');
    }



}
