<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\ProductCategoryParameter
 *
 * @property int $id
 * @property int $product_id
 * @property int $category_id
 * @property int $parameter_id
 * @property int $type
 * @property string $value
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|ProductCategoryParameter newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ProductCategoryParameter newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ProductCategoryParameter query()
 * @method static \Illuminate\Database\Eloquent\Builder|ProductCategoryParameter whereCategoryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductCategoryParameter whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductCategoryParameter whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductCategoryParameter whereParameterId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductCategoryParameter whereProductId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductCategoryParameter whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductCategoryParameter whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProductCategoryParameter whereValue($value)
 * @mixin \Eloquent
 * @property-read \App\Models\Parameter $parameter
 */
class ProductCategoryParameter extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'category_id',
        'parameter_id',
        'type',
        'value'
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function parameter()
    {
        return $this->belongsTo(Parameter::class);
    }
}
