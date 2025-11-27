<?php

namespace App\Models;

use App\Models\Traits\CategoryTrait;
use App\Traits\UniqueModelSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;

/**
 * App\Models\NavBarComposer
 *
 * @property int $id
 * @property int|null $parent_id
 * @property string $name
 * @property string $type
 * @property string $image
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read Category|null $parent
 * @property-read \Illuminate\Database\Eloquent\Collection|Category[] $subCategories
 * @property-read int|null $sub_categories_count
 * @method static \Illuminate\Database\Eloquent\Builder|Category newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Category newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Category query()
 * @method static \Illuminate\Database\Eloquent\Builder|Category whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Category whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Category whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Category whereParentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Category whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Category whereUpdatedAt($value)
 * @mixin \Eloquent
 * @property-read \Illuminate\Database\Eloquent\Collection|Category[] $children
 * @property-read int|null $children_count
 * @property-read \Illuminate\Database\Eloquent\Collection|Category[] $childrenRecursive
 * @property-read int|null $children_recursive_count
 * @property string|null $slug
 * @property-read mixed $translate_name
 * @property-read Category|null $parentRecursive
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Translate[] $translate
 * @property-read int|null $translate_count
 * @method static \Illuminate\Database\Eloquent\Builder|Category whereSlug($value)
 */
class Category extends Model
{
    use HasFactory, UniqueModelSlug, CategoryTrait;

    protected $fillable = [
        'parent_id',
        'name',
        'type',
        'image'
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function parent()
    {
        return $this->belongsTo(self::class, 'parent_id', 'id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function parentRecursive()
    {
        return $this->parent()->with('parentRecursive');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function children()
    {
        return $this->hasMany(self::class, 'parent_id', 'id')->orderBy('name');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function childrenRecursive()
    {
        return $this->children()->with('childrenRecursive');
    }

    /**
     * @return array
     */
    public function childrenAndSelfIds()
    {
        $ids = [];
        return $this->collectChildrenIds($this, $ids);
    }

    /**
     * @return array
     */
    public function parentAndSelfIds()
    {
        $ids = [];
        return $this->collectParentIds($this, $ids);
    }

    /**
     * @param $category
     * @param $ids
     * @return array
     */
    private function collectParentIds($category, &$ids)
    {
        if ($category->parent) {
            $this->collectParentIds($category->parent, $ids);
        }
        $ids[] = $category->id;
        return $ids;
    }

    /**
     * @param $category
     * @param $ids
     * @return array
     */
    private function collectChildrenIds($category, &$ids)
    {
        if ($category->childrenRecursive) {
            foreach ($category->childrenRecursive as $children) {
                $this->collectChildrenIds($children, $ids);
            }
        }
        $ids[] = $category->id;
        return $ids;
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\MorphMany
     */
    public function translate()
    {
        return $this->morphMany(Translate::class, 'translate');
    }

    /**
     * translate category name
     * @param $value
     * @return mixed
     */
    public function getTranslateNameAttribute($value)
    {
        if (App::getLocale() == 'sv') {
            return $this->name;
        }
        return optional($this->translate()->where('lang', App::getLocale())->first())->content ?? $this->name;
    }

    /**
     * @param $image
     * @return string
     */
    public function getImageAttribute($image): string
    {
        return $image && \Storage::disk('public')->exists($image)
            ? \Storage::disk('public')->url($image)
            : '';
    }
}
