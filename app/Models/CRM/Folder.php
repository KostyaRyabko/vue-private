<?php

namespace App\Models\CRM;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Models\User;

/**
 * App\Models\CRM\Folder
 *
 * @property int $id
 * @property int|null $parent_id
 * @property string $name
 * @property int $user_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read Folder|null $children
 * @method static \Illuminate\Database\Eloquent\Builder|Folder newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Folder newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Folder query()
 * @method static \Illuminate\Database\Eloquent\Builder|Folder rootFolders()
 * @method static \Illuminate\Database\Eloquent\Builder|Folder whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Folder whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Folder whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Folder whereParentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Folder whereUpdatedAt($value)
 * @mixin \Eloquent
 * @property-read int|null $children_count
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\CRM\CrmFiles[] $files
 * @property-read int|null $files_count
 * @property-read User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder|Folder whereUserId($value)
 */
class Folder extends Model
{
    use HasFactory;

    const FILE_ENTITY = 'folder';
    const FILE_ENTITY_COMPANY = 'company';

    protected $table = 'crm_folders';

    protected $fillable = [
        'name',
        'company_id',
        'is_favorit',
        'parent_id',
        'user_id'
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function children()
    {
        return $this->HasMany(self::class, 'parent_id');
    }

    /**
     * @return Folder|\Illuminate\Database\Eloquent\Builder
     */
    public function scopeRootFolders()
    {
        return self::whereParentId(null);
    }

    /**
     * @return BelongsToMany
     */
    public function files(): BelongsToMany
    {
        return $this->belongsToMany(CrmFiles::class, 'crm_folder_files', 'folder_id', 'file_id')
            ->where('entity', self::FILE_ENTITY);
    }

    /**
     * @return BelongsToMany
     */
    public function filesByCompany(): BelongsToMany
    {
        return $this->belongsToMany(CrmFiles::class, 'crm_folder_files', 'folder_id', 'file_id')
            ->where('entity', self::FILE_ENTITY_COMPANY);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function user()
    {
        return $this->hasOne(User::class, 'id', 'user_id');
    }

}
