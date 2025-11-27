<?php

namespace App\Models;

use App\Helpers\Helper;
use App\Traits\UniqueModelSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\Product
 *
 * @property int $id
 * @property string $primary_id
 * @property int|null $category_id
 * @property string|null $name
 * @property string|null $description
 * @property string $type
 * @property \Illuminate\Contracts\Routing\UrlGenerator|string $image
 * @property string|null $price
 * @property string|null $belstroj_price
 * @property string|null $slug
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $article_number
 * @property int|null report_count
 * @property string|null $unit
 * @property int $quantity_per_package
 * @property int|null $sell_as
 * @property int|null $sell_as_locked
 * @property array|null $elements
 * @property string $cost_price
 * @property-read \App\Models\Category|null $category
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\File[] $files
 * @property-read int|null $files_count
 * @property-read mixed $amount
 * @property-read mixed $element_items
 * @property-read float|int|null|string $user_price
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Image[] $images
 * @property-read int|null $images_count
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\ProductCategoryParameter[] $productCategoryParameters
 * @property-read int|null $product_category_parameters_count
 * @method static \Illuminate\Database\Eloquent\Builder|Product newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Product newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Product query()
 * @method static \Illuminate\Database\Eloquent\Builder|Product whereArticleNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Product whereBelstrojPrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Product whereCategoryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Product whereCostPrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Product whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Product whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Product whereElements($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Product whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Product whereImage($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Product whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Product wherePrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Product wherePrimaryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Product whereQuantityPerPackage($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Product whereSellAs($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Product whereSellAsLocked($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Product whereSlug($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Product whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Product whereUnit($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Product whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Product extends Model
{
    use HasFactory, UniqueModelSlug;

    const TOOL_TYPE = 'tool';
    const MATERIAL_TYPE = 'material';
    const PACKAGE_TYPE = 'package';

    const CLOTHES_TYPE = 'clothes';

    const TRANSFERS_TYPE = 'transfers';

    private $discount;
    private $stock;
    private $amount = 1;
    private $elementItems;

    protected $fillable = [
        'id',
        'primary_id',
        'category_id',
        'name',
        'description',
        'type',
        'image',
        'price',
        'article_number',
        'unit',
        'report_count',
        'quantity_per_package',
        'sell_as',
        'sell_as_locked',
        'elements',
        'belstroj_price',
        'cost_price',
        'parent',
        'customer_id'
    ];

    protected $casts = [
        'elements' => 'array'
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function images()
    {
        return $this->hasMany(Image::class)->orderByDesc('primary');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function productCategoryParameters()
    {
        return $this->hasMany(ProductCategoryParameter::class);
    }

    public function files()
    {
        return $this->morphMany(File::class, 'fileable');
    }

    /**
     * @param $image
     * @return \Illuminate\Contracts\Routing\UrlGenerator|string
     */
    public function getImageAttribute($image)
    {
        return \Storage::disk('public')->exists($image)
            ? \Storage::disk('public')->url($image)
            : url('images/default-product-img.png');
    }

    /**
     * @return float|int|null|string
     */
    public function getUserPriceAttribute()
    {
        if (Helper::showOnlyUserPrice()) {
            return $this->price = $this->belstroj_price;
        }

        if ($this->discount == 0) {
            return $this->price;
        }

        return $this->price - $this->price * $this->discount / 100;
    }

    /**
     * @return string|null
     */
    public function getStock(): ?string
    {
        return $this->stock;
    }

    /**
     * @param mixed $stock
     */
    public function setStock($stock): void
    {
        $this->stock = $stock;
    }

    /**
     * @return mixed
     */
    public function getDiscount()
    {
        return $this->discount;
    }

    /**
     * @param mixed $discount
     */
    public function setDiscount($discount): void
    {
        $this->discount = $discount;
    }

    /**
     * @param mixed $price
     */
    public function setPrice($price): void
    {
        $this->price = $price;
    }

    public function getUnitDisplay($isTooltip = false)
    {
        if ($this->type == 'tool') {
            if ($this->report_count === 1) {
                return $isTooltip ? 'product.B-day (tooltip)' : 'product.B-day';
            } elseif ($this->report_count === 2) {
                return $isTooltip ? 'product.K-day (tooltip)' : 'product.K-day';
            }
            return null;
        } elseif (\Lang::has('product.' . $this->unit, locale())) {
            return 'product.' . $this->unit;
        } else {
            return $this->unit;
        }
    }

    public function getPriceDisplay($isTooltip = false)
    {
        return $this->sell_as == 1 && !$this->sell_as_locked ? 'product.fp' : $this->getUnitDisplay($isTooltip);
    }

    public function getUnitDisplayTranslated($isTooltip = false)
    {
        $unitDisplay = $this->getUnitDisplay($isTooltip);
        if ($unitDisplay && \Lang::has($unitDisplay, locale())) {
            $unitDisplay = \Lang::get($unitDisplay, [], locale());
        }
        return $unitDisplay;
    }

    public function getPriceDisplayTranslated($isTooltip = false)
    {
        $priceDisplay = $this->getPriceDisplay($isTooltip);
        if ($priceDisplay && \Lang::has($priceDisplay, locale())) {
            $priceDisplay = \Lang::get($priceDisplay, [], locale());
        }
        return $priceDisplay;
    }

    public function getParameters()
    {
        $result = [];
        $temp = [];
        foreach ($this->productCategoryParameters->groupBy('parameter.name') as $name => $items) {
            foreach ($items as $key => $item) {
                if ($name == 'Stamdiameter') {
                    array_unshift(
                        $result,
                        [
                            'name' => $name,
                            'value' => join(' ', [$item->value, $item->parameter->unit])
                        ]
                    );
                } elseif ($name == 'Längd i mm') {
                    array_push(
                        $result,
                        [
                            'name' => $name,
                            'value' => join(' ', [$item->value, $item->parameter->unit])
                        ]
                    );
                } else {
                    $temp[$name][] = empty($item->parameter->unit) ? $item->value : join(
                        ' ',
                        [
                            $item->value,
                            $item->parameter->unit
                        ]
                    );
                }
            }
        }
        foreach ($temp as $key => $param) {
            $result[] = [
                'name' => $key,
                'value' => join(', ', $param)
            ];
        }
        return collect($result);
    }

    /**
     * @return bool
     */
    public function isPackage(): bool
    {
        return $this->type == self::PACKAGE_TYPE;
    }

    /**
     * @return bool
     */
    public function isTool(): bool
    {
        return $this->type == self::TOOL_TYPE;
    }

    public function getElementItemsAttribute()
    {
        if (!is_countable($this->elementItems)) {
            if (is_array($this->elements)) {
                $primaryIds = [];
                foreach ($this->elements as $key) {
                    $primaryIds = array_merge($primaryIds, array_column($key, 'id'));
                }
                $products = self::whereIn('primary_id', $primaryIds)->get();
                foreach ($this->elements as $element) {
                    foreach ($element as $item) {
                        $products->filter(
                            function ($el) use ($item) {
                                if ($el->primary_id == $item['id']) {
                                    $el->setAmount($item['amount']);
                                }
                            }
                        );
                    }
                }
                Helper::fillProductsDiscountAndStockInfo($products);
                $this->elementItems = $products->groupBy('type');
                $this->elementItems->show_only_user_price = Helper::showOnlyUserPrice();
            } else {
                $this->elementItems = collect();
            }
        }
        return $this->elementItems;
    }

    public function setAmount($value)
    {
        $this->amount = $value;
    }

    public function getAmountAttribute()
    {
        return $this->amount;
    }
}
