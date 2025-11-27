<?php

namespace App\Http\Resources;

use App\Helpers\Helper;
use App\Models\Attributes;
use App\Providers\BladeServiceProvider;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\DB;

/**
 * Class ProductResource
 * @package App\Http\Resources
 */
class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $data = [
            'id' => $this->id,
            'is_package' => $this->isPackage(),
            'is_tool' => $this->type == 'tool',
            'primary_id' => $this->primary_id,
            'image' => $this->image,
            'name' => $this->name,
            'article_number' => $this->article_number,
            'unit' => $this->unit,
            'unit_display' =>  $this->getUnitDisplayTranslated(),
            'unit_display_tooltip' =>  $this->getUnitDisplayTranslated(true),
            'price_display' => $this->getPriceDisplayTranslated(),
            'price_display_tooltip' => $this->getPriceDisplayTranslated(true),
            'package_display' => \Lang::get('product.fp', [], locale()),
            'sell_as' => $this->sell_as,
            'sell_as_locked' => $this->sell_as_locked,
            'quantity_per_package' => $this->quantity_per_package,
            'discount' => $this->getDiscount(),
            'type' => \Str::ucfirst($this->type),
            'price_formatted' => BladeServiceProvider::render($this->price),
            'price' => $this->price,
            'cost_price' => $this->cost_price,
            'user_price' => BladeServiceProvider::render($this->user_price),
            'isFavorite' => !is_null($this->isFavorite),
            'showFavorite' => !Helper::withoutClient(),
            'authUser' => Helper::authUser(),
            'amount' => $this->amount,
            'slug' => $this->slug ?? $this->id,
            'show_only_user_price' => (bool)$this->show_only_user_price,
            'product_url' => route(locale() . '.shop-product') . '/' . $this->id
        ];


        $attributes = [];
        if ($this->type == 'clothes') {
            $listAttributes = $this->getAttributesList($this->id);
            $data['attributes'] = $listAttributes;
        }

        if ($this->show_only_user_price && $this->belstroj_price !== null) {
            $data['user_price'] = $this->belstroj_price;
            $data['price'] = $this->belstroj_price;
            $data['discount'] = 0;
        }

        if ($this->isPackage()) {
            foreach ($this->getElementItemsAttribute() as $type => $elementItems) {
                $data['package_prices'][$type] = [
                    'price' => BladeServiceProvider::render(
                        $elementItems->sum(function ($pr) {
                            return $pr->price * $pr->amount;
                        })
                    ),
                    'unit_display' => $elementItems->first()->getUnitDisplayTranslated(),
                    'user_price' => BladeServiceProvider::render(
                        $elementItems->sum(function ($pr) {
                            return $pr->user_price * $pr->amount;
                        })
                    ),
                ];

                $data['show_only_user_price'] = Helper::showOnlyUserPrice();

                if (isset($data['elements'])) {
                    $data['elements'] = $data['elements']->merge($elementItems->map(function ($item) {
                        return new ProductResource($item);
                    }));
                } else {
                    $data['elements'] = $elementItems->map(function ($item) {
                        return new ProductResource($item);
                    });
                }
            }
        }
        return $data;
    }

    public function getAttributesList($id)
    {

        $attributesList = [];

        $listQuery = DB::select('SELECT DISTINCT attribute_id FROM product_attributes_relation WHERE product_id = ?', [$id]);
        foreach ($listQuery ?? [] as $aItem) {
            $attributeData = Attributes::findOrFail($aItem->attribute_id);
            $aValues = DB::select('SELECT id, attribute_id, value_name FROM attributes_values WHERE attribute_id = ? AND id IN (SELECT value_id FROM product_attributes_relation WHERE attribute_id = ? AND product_id = ?)', [$aItem->attribute_id, $aItem->attribute_id, $id]);
            $valsList = [];
            foreach ($aValues ?? [] as $avItem) {
                $valsList[] = [
                    'id' => $avItem->id,
                    'attribute_id' => $avItem->attribute_id,
                    'value' => $avItem->value_name
                ];
            }
            $attributesList[] = [
                'label' => $attributeData->attribute_name,
                'values' => $valsList
            ];
        }

        return $attributesList;
    }
}
