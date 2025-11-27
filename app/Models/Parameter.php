<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;

/**
 * App\Models\Parameter
 *
 * @property int $id
 * @property int $type
 * @property string|null $name
 * @property string|null $unit
 * @property string|null $options
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|Parameter newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Parameter newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Parameter query()
 * @method static \Illuminate\Database\Eloquent\Builder|Parameter whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Parameter whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Parameter whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Parameter whereOptions($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Parameter whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Parameter whereUnit($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Parameter whereUpdatedAt($value)
 * @mixin \Eloquent
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\ProductCategoryParameter[] $productParams
 * @property-read int|null $product_params_count
 * @property-read mixed $translate_name
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Translate[] $translate
 * @property-read int|null $translate_count
 */
class Parameter extends Model
{
    use HasFactory;

    const TEXT_TYPE = 1;
    const NUMBER_TYPE = 2;
    const LIST_TYPE = 3;

    const SPECIAL_SHIPPING_KEY = 'Anläggning';
    const SPECIAL_SHIPPING_VALUE = 'Ja';

    protected $fillable = [
        'type',
        'name',
        'unit',
        'options'
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function productParams()
    {
        return $this->hasMany(ProductCategoryParameter::class, 'parameter_id', 'id');
    }

    /**
     * @return bool
     */
    public function isTextType(): bool
    {
        return $this->type === self::TEXT_TYPE;
    }

    /**
     * @return bool
     */
    public function isNumberType(): bool
    {
        return $this->type === self::NUMBER_TYPE;
    }

    /**
     * @return bool
     */
    public function isListType(): bool
    {
        return $this->type === self::LIST_TYPE;
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\MorphMany
     */
    public function translate()
    {
        return $this->morphMany(Translate::class, 'translate');
    }

    /**
     * @param $value
     * @return \Illuminate\Database\Eloquent\HigherOrderBuilderProxy|mixed
     */
    public function getNameAttribute($value)
    {
        if(App::getLocale() == 'sv') return $value;
        return optional($this->translate()->where('lang', App::getLocale())->first())->content ?? $value;
    }

    /**
     * translate name
     * @param $value
     * @return mixed
     */
    public function getTranslateNameAttribute($value)
    {
        if(App::getLocale() == 'sv') return $this->name;
        return optional($this->translate()->where('lang', App::getLocale())->first())->content ?? $this->name;
    }
}
