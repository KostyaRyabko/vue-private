<?php

namespace App\Services;

use App\Helpers\Helper;
use App\Http\Resources\ProductResource;
use App\Models\Attributes;
use App\Models\AttributeValues;
use App\Models\CRM\Contact;
use App\Models\Category;
use App\Models\File;
use App\Models\Image;
use App\Models\Product;
use App\Models\ProductCategoryParameter;
use App\Models\RelationProducts;
use App\Providers\BladeServiceProvider;
use App\Services\CRM\SettingsService;
use Illuminate\Support\Facades\DB;

class ShopAttributesService
{
    /**
     * @var ApiService
     */
    private $productService;
    /**
     * @var DataForLeftSideShopPageService
     */
    private $dataForLeftSideShopPageService;
    /**
     * @var WishlistService
     */
    private $wishlistService;

    /**
     * @var ApiService
     */
    private $apiService;

    private $settingsService;

    /**
     * @var CustomerService
     */
    private $customerService;

    /**
     * ShopController constructor.
     * @param ProductService $productService
     * @param DataForLeftSideShopPageService $dataForLeftSideShopPageService
     * @param WishlistService $wishlistService
     * @param ApiService $apiService
     */
    public function __construct(ProductService $productService,
                                DataForLeftSideShopPageService $dataForLeftSideShopPageService,
                                WishlistService $wishlistService,
                                ApiService $apiService,
                                SettingsService $settingsService,
                                CustomerService $customerService)
    {
        $this->productService = $productService;
        $this->dataForLeftSideShopPageService = $dataForLeftSideShopPageService;
        $this->wishlistService = $wishlistService;
        $this->apiService = $apiService;
        $this->settingsService = $settingsService;
        $this->customerService = $customerService;
    }

    public function syncAttributes()
    {
        $list = $this->apiService->getAttributesList();

        \DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Attributes::truncate();
        AttributeValues::truncate();
        \DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        foreach ($list as $item) {
            Attributes::create([
                'id' => $item['attribute']['id'],
                'attribute_name' => $item['attribute']['name']
            ]);

            foreach ($item['values'] ?? [] as $aval) {
                AttributeValues::create([
                    'id' => $aval['id'],
                    'attribute_id' => $aval['attribute_id'],
                    'value_name' => $aval['name']
                ]);
            }
        }
    }

    public function getProductByAttributes($values, $id)
    {
        $cnter = count($values);
        $placeholders = rtrim(str_repeat('?, ', count($values)), ', ');
        $params = array_merge($values, [$id, $cnter]);
        $query = "
            SELECT product_id
            FROM product_attributes_relation as par
            JOIN products as pr ON par.product_id = pr.id
            WHERE par.value_id IN ({$placeholders})
            AND pr.parent = ?
            GROUP BY par.product_id
            HAVING COUNT(DISTINCT par.attribute_id) = ?
        ";
        $product = DB::select($query, $params);

        if (!empty($product)) return $this->getProductData($product[0]->product_id);
        return false;
    }

    public function getAtrributeValues($id)
    {
        $list = AttributeValues::where('id', $id)->get();
    }

    public function getProductData($slug) {
        if (is_numeric($slug)) {
            $product = $this->productService->getProduct($slug);
            $relatedProducts = $this->getRelationProduct($product->primary_id);

            if (empty($product->slug)) {
                return ['success' => false];
            }
        } else {

            $product = $this->productService->getAndFillProductBySlug($slug);
            $relatedProducts = $this->getRelationProduct($product->primary_id);
        }
        /**
         * If product not found
         */
        if (!$product) {
            return ['success' => false];
        }

        list($type, $id) = explode('-', $product->primary_id);

        if ($type !== 'p') {
            $stockOnLager = $this->apiService->getProductStock($product->primary_id);
        } else {
            $stockOnLager = null;
        }

        $paramsFinal = [];
        if ($product->productCategoryParameters->isNotEmpty()) {
            $params = $product->getParameters();
            error_log('COUNT PARAMS: ' . count($params));
            $count = count($params);
            $paramsCols = $params->chunk(ceil($count / ($count > 1 ? 2 : 1)));

            $paramsFirst = $paramsCols->first();
            if ($count > 1) {
                $paramsLast = $paramsCols->last();
            }
        }

        foreach ($paramsFirst ?? [] as $parameterValue) {
            $paramsFinal[] = [
                'name' => $parameterValue['name'],
                'value' => $parameterValue['value']
            ];
        }

        foreach ($paramsLast ?? [] as $parameterValue) {
            $paramsFinal[] = [
                'name' => $parameterValue['name'],
                'value' => $parameterValue['value']
            ];
        }


        $contacts = [];
        $listAttributes = [];

        $productCategory = Category::findOrFail($product->category_id);

        $specialChars = '/[åäöÅÄÖ¼½¾\/]/u';

        // Заменяем шведские символы, дроби и / на дефисы
        $finName = preg_replace($specialChars, '-', $productCategory->name);
        $contactsList = [];
        if ($product->type == 'clothes') {
            $objects = $this->customerService->getObjects();
            $contacts = $this->customerService->getContactsWithObjects($objects);
            if (!empty($contacts)) {

                foreach ($contacts as $key => $ocontact) {
                    $contact = Contact::where('primary_id', $ocontact->id)->first();
                    $sizesList = !empty($contact->sizes_map) ? json_decode($contact->sizes_map, true) : [];
                    $size = 0;
                    if (empty($sizesList)) {
                        $size  = 0;
                    } else {
                        foreach ($sizesList as $skey => $sValue) {
                            foreach ($sValue as $sCat => $sCatVal) {
                                if ($sCat == $finName) {
                                    $size = $sCatVal;
                                    break(2);
                                }
                            }
                        }
                    }
                    $contactsList[] = [
                        'id' => $ocontact->id,
                        'name' => $ocontact->name,
                        'email' => $ocontact->email,
                        'phone' => $ocontact->phone,
                        'type' => $ocontact->type,
                        'has_account' => $ocontact->has_account,
                        'is_shop_admin' => $ocontact->is_shop_admin,
                        'size_id' => $size,
                        'primary_id' => $ocontact->primary_id,
                        'phone_number' => $ocontact->phone_number
                    ];

                }
            }
            $listAttributes = $this->getAttributesList($product->id);
        }

        $images = Image::where('product_id', '=', $product->id)->where('primary', '=', 0)->get();

        $subImagesList = [];

        if (!empty($images)) {
            foreach ($images as $secondaryImage) {
                $urlI2 = str_replace(' ', '', $secondaryImage->url);
                if ($urlI2 != '') {
                    $subImagesList[] = $urlI2;
                }
            }
        }

        $data = [
            'package_prices' => [],
            'show_only_user_price' => false
        ];

        if ($product->isPackage()) {
            foreach ($product->getElementItemsAttribute() as $type => $elementItems) {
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

        $packagePrice = 0;
        $userPackagePrice = 0;
        $unitDisplay = $product->getPriceDisplayTranslated();
        $unitDisplayTooltip = $product->getPriceDisplayTranslated(true);
        if (isset($data['elements']) && !empty($data['elements'])) {
            $unitDisplay = $data['elements'][0]->getPriceDisplayTranslated();
            if ($unitDisplay && \Lang::has($unitDisplay, locale())) {
                $unitDisplay = \Lang::get($unitDisplay, [], locale());
            }
            $unitDisplayTooltip = $data['elements'][0]->getPriceDisplayTranslated(true);
            if ($unitDisplayTooltip && \Lang::has($unitDisplayTooltip, locale())) {
                $unitDisplayTooltip = \Lang::get($unitDisplayTooltip, [], locale());
            }
            foreach ($data['elements'] as $keyEl => $valueEl) {
                $packagePrice += $valueEl->price * $valueEl->amount;
                $userPackagePrice += $valueEl->user_price * $valueEl->amount;
            }
        }

        $discount = $product->getDiscount();
        $userPackagePrice = round($userPackagePrice, 2);
        if ($packagePrice !== 0 && $userPackagePrice !== 0) {
            $discount = round(($packagePrice - $userPackagePrice) / $packagePrice * 100, 2);
        }

        $restoringArray = [
            'id' => $product->id,
            'is_package' => $product->isPackage(),
            'package_price' => $packagePrice,
            'user_package_price' => $userPackagePrice,
            'onlyUserPrice' => \App\Helpers\Helper::showOnlyUserPrice(),
            'priceDisplayTranslated' => $unitDisplay,
            'priceDisplayTranslatedFull' => $unitDisplayTooltip,
            'userPrice' => $product->user_price,
            'discount' => $discount,
            'amount' => $product->amount,
            'stock' => $product->getStock(),
            'primary_id' => $product->primary_id,
            'description' => $product->description,
            'files' => $product->files,
            'name' => $product->name,
            'type' => $product->type,
            'image' => $product->image,
            'images' => $subImagesList,
            'price' => $product->price,
            'article_number' => $product->article_number,
            'unit' => $product->unit,
            'report_count' => $product->report_count,
            'quantity_per_package' => $product->quantity_per_package,
            'sell_as' => $product->sell_as,
            'sell_as_locked' => $product->sell_as_locked,
            'elements' => $product->elements,
            'sub_prices' => $data,
            /*'elementsPrice' => $elements->sum(function($pr) { return $pr->price * $pr->amount; }),*/
            'belstroj_price' => $product->belstroj_price,
            'cost_price' => $product->cost_price,
            'stockOnLager' => $stockOnLager,
            'relatedProducts' => $relatedProducts,
            'category' => $finName,
            'attributes' => $listAttributes,
            'params' => $paramsFinal,
            'contacts' => $contactsList,
            'success' => true,
        ];

        if (\App\Helpers\Helper::authUser() && isset(session('user')->account_type) && session('user')->account_type == 1) {
            $restoringArray['account_type'] = session('user')->account_type;

            $restoringArray['current_user_id'] = session('user')->id;
        }
        return $restoringArray;
    }

    public function saveContactSizes($id, $size, $sizeValue)
    {

        $newSizesMap = $this->getDefaultSizesMap();
        foreach ($newSizesMap as $key => $value) {
            foreach ($value as $sKey => $sValue) {
                $newSizesMap[$key][$sKey] = 0;
            }
        }
        $contact = Contact::where('primary_id', $id)->first();
        if (!empty($contact->sizes_map)) {
            $newSizesMap = json_decode($contact->sizes_map, true);
        }
        foreach ($newSizesMap as $key => $value) {
            foreach ($value as $sKey => $sValue) {
                if ($sKey == $size) {
                    $newSizesMap[$key][$sKey] = $sizeValue;
                }
            }
        }
        $contact->sizes_map = json_encode($newSizesMap);
        $contact->save();
        return true;
    }

    public function setContactSizesGrid($id, $categories)
    {
        $defaultList = $this->getDefaultSizesMap();
        foreach ($defaultList as $key => $item) {
            foreach ($item as $category => $attribute) {
                $defaultList[$key][$category] = (isset($categories[$category])) ? $categories[$category] : 0;
            }
        }

        $contact = Contact::where('primary_id', $id)->first();
        $contact->sizes_map = json_encode($defaultList);
        $contact->save();

        return [
            'success' => true
        ];
    }

    public function getContactSizesGrid($id)
    {
        $contact = Contact::where('primary_id', $id)->first();
        $sizesList = !empty($contact->sizes_map) ? json_decode($contact->sizes_map, true) : [];

        $defaultList = $this->getDefaultSizesMap();

        $labelsList = $this->getLabels();

        $newList = [];

        foreach ($defaultList as $key => $item) {
            $newList[$key] = [
                'data' => [
                    'label' => $labelsList[$key]['label'],
                    'name' => $labelsList[$key]['name']
                ],
                'attributes' => []
            ];
            foreach ($item as $category => $attribute) {
                $attributeItem = Attributes::findOrFail($attribute);
                $attributeValues = AttributeValues::where('attribute_id', $attribute)->get();
                $valsList = [];
                foreach ($attributeValues ?? [] as $aValItem) {
                    $valsList[] = [
                        'id' => $aValItem->id,
                        'name' => $aValItem->value_name
                    ];
                }
                $contactAttributeSelected = 0;
                if (!empty($sizesList)) {
                    $contactAttributeSelected = isset($sizesList[$key][$category]) ? $sizesList[$key][$category] : 0;
                }
                $newList[$key]['attributes'][$category] = [
                    'name' => $labelsList[$key]['attributes'][$category]['name'],
                    'attribute' => [
                        'id' => $attributeItem->id,
                        'name' => $attributeItem->attribute_name,
                        'hasLabel' => $labelsList[$key]['attributes'][$category]['notice']
                    ],

                    'values_list' => $valsList,
                    'user_choice' => $contactAttributeSelected
                ];

            }
        }

        return [
            'contact' => [
                'id' => $contact->id,
                'name' => $contact->name,
                'primary_id' => $contact->primary_id,
                'company_id' => $contact->company_id,
                'phone' => $contact->phone_number,
                'email' => $contact->email,
                'status' => $contact->status_id,
                'type' => $contact->type
            ],
            'list' => $newList
        ];
    }

    public function getLabels()
    {
        return [
            'lbGroup' => [
                'label' => 'includes_trousers',
                'name' => 'pants_trousers',
                'attributes' => [
                    'Byxor' => [
                        'name' => 'Byxor',
                        'notice' => true
                    ],
                    'Shorts' => [
                        'name' => 'Shorts',
                        'notice' => false
                    ],
                    'Regnbyxor' => [
                        'name' => 'Regnbyxor',
                        'notice' => false,
                    ],
                    'Underst-ll' => [
                        'name' => 'Underställ',
                        'notice' => false,
                    ]
                ]
            ],
            'ubGroup' => [
                'label' => 'includes_long_sleeve',
                'name' => 'tshirts_sweaters_jackets',
                'attributes' => [
                    'T-Shirts' => [
                        'name' => 'T-Shirts',
                        'notice' => true
                    ],
                    'V-star' => [
                        'name' => 'Västar',
                        'notice' => false
                    ],
                    'Tr-jor' => [
                        'name' => 'Tröjor',
                        'notice' => false
                    ],
                    'Jackor' => [
                        'name' => 'Jackor',
                        'notice' => true
                    ],
                ]
            ],
            'otGroup' => [
                'label' => 'includes_beanies_belts_helmets',
                'name' => 'other',
                'attributes' => [
                    'Socks' => [
                        'name' => 'Strumpor',
                        'notice' => false
                    ],
                    '-vrigt' => [
                        'name' => 'Övrigt',
                        'notice' => true
                    ],
                    'Skyddskor' => [
                        'name' => 'Skyddskor',
                        'notice' => false
                    ]
                ]
            ]
        ];
    }

    public function getDefaultSizesMap()
    {
        return [
            'lbGroup' => [
                'Byxor' => 3,
                'Shorts' => 14,
                'Underst-ll' => 7,
                'Regnbyxor' => 8
            ],
            'ubGroup' => [
                'T-Shirts' => 9,
                'V-star' => 12,
                'Tr-jor' => 10,
                'Jackor' => 11,
            ],
            'otGroup' => [
                'Socks' => 5,
                '-vrigt' => 4,
                'Skyddskor' => 6
            ]
        ];
    }

    public function getAttributesList($id)
    {

        $attributesList = [];

        $listQuery = DB::select('SELECT DISTINCT attribute_id FROM product_attributes_relation WHERE product_id = ?', [$id]);
        foreach ($listQuery ?? [] as $aItem) {
            $attributeData = Attributes::findOrFail($aItem->attribute_id);
            $aValues = DB::select('SELECT id, attribute_id, value_name FROM attributes_values WHERE attribute_id = ? AND id IN (SELECT value_id FROM product_attributes_relation WHERE attribute_id = ? AND product_id = ?)', [$aItem->attribute_id, $aItem->attribute_id, $id]);
            $valsList = [];
            $containsSizes = false;
            foreach ($aValues ?? [] as $avItem) {
                $valsList[] = [
                    'id' => $avItem->id,
                    'attribute_id' => $avItem->attribute_id,
                    'value' => $avItem->value_name
                ];
                if (is_string($avItem->value_name) && in_array($avItem->value_name, ['XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL', 'XXXXL'])) {
                    $containsSizes = true;
                }
            }
            if ($containsSizes) {
                $sizeOrder = ["XS" => 0, "S" => 1, "M" => 2, "L" => 3, "XL" => 4, "XXL" => 5, "XXXL" => 6, "XXXXL" => 7];
                usort($valsList, function ($a, $b) use ($sizeOrder) {
                    return ($sizeOrder[$a["value"]] ?? PHP_INT_MAX) - ($sizeOrder[$b["value"]] ?? PHP_INT_MAX);
                });
            }
            $attributesList[] = [
                'label' => $attributeData->attribute_name,
                'values' => $valsList
            ];
        }

        return $attributesList;
    }

    private function getRelationProduct(string $primary_id)
    {
        $relatedProductsWithUser = RelationProducts::where('product_id', $primary_id)
            ->where('relation_product_id', '!=', $primary_id)
            ->where('user_add', 1)
            ->orderBy('rate', 'desc')
            ->get()
            ->take(5);

        $relatedProductsWithoutUser = RelationProducts::where('product_id', $primary_id)
            ->distinct('relation_product_id')
            ->where('user_add', 0)
            ->where('relation_product_id', '!=', $primary_id)
            ->orderBy('rate', 'desc')
            ->get()
            ->take(3);

        $mergedRelatedProducts = $relatedProductsWithUser->merge($relatedProductsWithoutUser);

        $ids = [];
        $countProductsWitoutUser = 0;
        foreach ($mergedRelatedProducts as $relatedProduct) {
            if (in_array($relatedProduct->relation_product_id, $ids)) {
                continue;
            }

            if ($relatedProduct->user_add === 0) {
                $countProductsWitoutUser++;
                if ($countProductsWitoutUser > 3) {
                    continue;
                }
            }

            $ids[] = $relatedProduct->relation_product_id;
        }

        return Product::with('images')->whereIn('primary_id', $ids)->get()->keyBy('primary_id');
    }

    /**
     * @param $primary_id
     * @param $order_id
     * @return \App\Http\Resources\ProductResource
     * @throws \App\Exceptions\ApiService\ApiTokenExpired
     */
    public function getResourceProduct($primary_id, $order_id = null)
    {
        return $this->productService->getResourceProduct($primary_id, $order_id);
    }
}
