<?php

namespace App\Models\CRM;

use App\Models\User;
use CurrentSeller;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * App\Models\CRM\CallList
 *
 * @property int $id
 * @property int|null $crm_category_id
 * @property string $name
 * @property string|null $color
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read Collection|\App\Models\CRM\Company[] $companies
 * @property-read int|null $companies_count
 * @method static Builder|CallList newModelQuery()
 * @method static Builder|CallList newQuery()
 * @method static Builder|CallList query()
 * @method static Builder|CallList whereColor($value)
 * @method static Builder|CallList whereCreatedAt($value)
 * @method static Builder|CallList whereCrmCategoryId($value)
 * @method static Builder|CallList whereId($value)
 * @method static Builder|CallList whereName($value)
 * @method static Builder|CallList whereStatus($value)
 * @method static Builder|CallList whereUpdatedAt($value)
 * @mixin \Eloquent
 * @property-read \App\Models\CRM\CrmCategory|null $category
 * @property-read Collection|User[] $users
 * @property-read int|null $users_count
 * @property string|null $delete_at
 * @property string|null $archived_at
 * @method static Builder|CallList whereArchivedAt($value)
 * @method static Builder|CallList whereDeleteAt($value)
 * @property int|null $author_id
 * @method static Builder|CallList whereAuthorId($value)
 */
class CallList extends Model
{
    use HasFactory;

    public const USER_LIST = 'user create';
    public const UPLOAD_LIST = 'main file';

    public $table = 'crm_call_lists';

    protected $fillable = [
        'crm_category_id',
        'name',
        'color',
        'status',
        'author_id',
    ];

    /**
     * @return BelongsToMany
     */
    public function companies(): BelongsToMany
    {
        return $this->belongsToMany(Company::class, 'crm_call_list_companies', 'call_list_id', 'company_id');
    }

    /**
     * @return BelongsTo
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(CrmCategory::class, 'crm_category_id');
    }

    /**
     * @return BelongsToMany
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'crm_user_call_lists', 'call_list_id', 'user_id');
    }

    /**
     * @param $request
     * @return bool
     */
    public static function isCallListCreated($request): bool
    {
        return CallList::where('name', $request->list_name)->exists();
    }

    /**
     * @param $request
     * @return CallList|Model
     */
    public static function createCallList($request)
    {
        return CallList::create([
            'name' => $request->list_name,
            'status' => CallList::USER_LIST,
            'author_id' => CurrentSeller::user()->id
        ]);
    }

    /**
     * @return CallList[]|Builder[]|Collection|\Illuminate\Database\Query\Builder[]|\Illuminate\Support\Collection
     */
    public static function getCallListWhereHasCompanies()
    {
        return CallList::whereHas('companies')
            ->whereNull('archived_at')
            ->whereNull('delete_at')
            ->orderBy('name')
            ->get();
    }

}
