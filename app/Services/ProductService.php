<?php

namespace App\Services;

use App\Exceptions\ApiService\ApiTokenExpired;
use App\Helpers\Helper;
use App\Http\Resources\ProductResource;
use App\Models\Category;
use App\Models\CRM\Contact;
use App\Models\CRM\CrmCustomer;
use App\Models\Parameter;
use App\Models\Product;
use App\Models\Translate;
use App\Models\User;
use App\Models\Wishlist;
use App\Models\Search;
use App\Models\WishlistCategory;
use App\Services\Traits\ListBaseParams;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\App;

/**
 * Class ProductService
 * @package App\Services
 */
class ProductService
{
    use ListBaseParams;

    /**
     * @var ApiService
     */
    private $apiService;

    /**
     * @var array
     */
    private $categoriesId = [];

    /**
     * @var Product
     */
    private $productModel;
    private $categoryModel;

    private $paginate = 48;

    /**
     * @var array
     */
    public $idsProducts = [];

    /**
     * @var Wishlist
     */
    public $wishlistModel;

    /***
     * @var Search
     */
    public $searchModel;

    /**
     * ProductService constructor.
     * @param ApiService $apiService
     * @param Product $product
     * @param Category $category
     */
    public function __construct(ApiService $apiService, Product $product, Category $category, Wishlist $wishlistModel, Search $searchModel)
    {
        $this->apiService = $apiService;
        $this->productModel = $product;
        $this->categoryModel = $category;
        $this->wishlistModel = $wishlistModel;
        $this->searchModel = $searchModel;
    }

    /**
     * Find product by product id
     * @param $id
     * @return Product
     * @throws \App\Exceptions\ApiService\ApiTokenExpired
     */
    public function getProduct($id)
    {
        $product = Product::with('images')->findOrFail($id);
        $this->fillProductDiscountAndStockInfo($product);
        return $product;
    }

    /**
     * @param $primary_id
     * @param $order_id
     * @return ProductResource
     * @throws ApiTokenExpired
     */
    public function getResourceProduct($primary_id, $order_id)
    {
        $product = Product::where('primary_id', $primary_id)->firstOrFail();
        $this->fillProductDiscountAndStockInfo($product, $order_id);
        return new ProductResource($product);
    }

    /**
     * Find product by unique product slug
     * @param $slug
     * @return \Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Eloquent\Model|object|null
     */
    public function getAndFillProductBySlug($slug)
    {
        $product = $this->getProductBySlug($slug);
        $this->fillProductDiscountAndStockInfo($product);

        return $product;
    }

    /**
     * @param $slug
     *
     * @return \Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Eloquent\Model
     */
    public function getProductBySlug($slug)
    {
        return Product::with('images')->where('slug', $slug)->firstOrFail();
    }

    /**
     * Find product by primary_id
     * @param $primary_id
     * @return \Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Eloquent\Model|object|null
     * @throws \App\Exceptions\ApiService\ApiTokenExpired
     */
    public function getAndFillProductByPrimaryId($primary_id)
    {
        $product = Product::with('images')
            ->where('primary_id', $primary_id)
            ->first();
        if ($product) {
            $this->fillProductDiscountAndStockInfo($product);
        }
        return $product;
    }

    /**
     * Search products
     * @param $search
     * @return Product[]|\Illuminate\Database\Eloquent\Builder[]|\Illuminate\Database\Eloquent\Collection|\Illuminate\Database\Query\Builder[]|\Illuminate\Support\Collection
     * @throws \App\Exceptions\ApiService\ApiTokenExpired
     */
    public function searchProducts($search)
    {
        $search = addslashes($search);
        $this->saveRequestToDB($search);

            if (\App\Helpers\Helper::authUser() && (\App\Helpers\Helper::isSeller()
                    )) {
                $products = Product::where('name', 'like', "%$search%")
                    ->whereNull('parent')
                    ->orWhere('description', 'like', "%$search%")
                    ->orWhere('article_number', 'like', "%$search%")
                    ->orderByRaw('CASE WHEN name LIKE "' . $search . '" THEN 1 WHEN name LIKE "' . $search . '%" THEN 2
        WHEN name LIKE "%' . $search . '" THEN 4 ELSE 3 END')
                    ->limit(15)
                    ->get();
            } else {
                $products = Product::whereNotIn('type', ['clothes', 'transfers'])
                    ->where('name', 'like', "%$search%")
                    ->orWhere('description', 'like', "%$search%")
                    ->orWhere('article_number', 'like', "%$search%")
                    ->orderByRaw('CASE WHEN name LIKE "' . $search . '" THEN 1 WHEN name LIKE "' . $search . '%" THEN 2
        WHEN name LIKE "%' . $search . '" THEN 4 ELSE 3 END')
                    ->limit(15)
                    ->get();
            }
        $this->fillProductsDiscountAndStockInfo($products);
        return $products;
    }

    /**
     * @param $search
     */
    public function searchCategories($search)
    {
        $locale = App::getLocale();
        $search = addslashes($search);
        if ($locale == 'sv') {
            $categories = Category::whereNotIn('type', ['clothes', 'transfers'])
                ->where('name', 'like', "%$search%")
                ->orderByRaw(
                    'CASE WHEN name LIKE "' . $search . '" THEN 1 WHEN name LIKE "' . $search . '%" THEN 2
            WHEN name LIKE "%' . $search . '" THEN 4 ELSE 3 END'
                )
                ->limit(15)
                ->get();
        } else {
            $categories = Category::join(
                    'translates', 'translates.translate_id', '=', 'categories.id'
                )
                ->select(['categories.id as id', 'categories.slug as slug', 'translates.content as name'])
                ->where([
                    ['translates.translate_type', Category::class],
                    ['translates.lang', $locale],
                    ['translates.content', 'like', "%$search%"]
                ])
                ->orderByRaw(
                    'CASE WHEN name LIKE "' . $search . '" THEN 1 WHEN name LIKE "' . $search . '%" THEN 2
            WHEN name LIKE "%' . $search . '" THEN 4 ELSE 3 END'
                )
                ->limit(15)
                ->get();
        }
        return $categories;
    }

    /**
     * @param $categoriesId
     * @return mixed
     */
    public function getSelectedCategories($categoriesId)
    {
        $categories = $this->categoryModel
            ->whereIn('id', $categoriesId)
            ->get();
        return $this->markSelected($categories);
    }


    /**
     * @param $collection
     * @return mixed
     */
    public function markSelected($categories)
    {
        $categories->map(function ($item) {
            $item->checked = true;
        });

        return $categories;
    }

    public function getItemsOrItemWithSearch($order, $dir, $search)
    {
        $queryBuilder = $this->getQueryBuilder();
        if ($search) {
            $searchItems = $queryBuilder
                ->where('article_number', 'like', $search . '%')
                ->get('products.*');
            if ($searchItems->count() == 1) {
                return $searchItems->first();
            }
            $queryBuilder = $this->getQueryBuilder()->where('name', 'like', '%' . $search . '%')
                ->orWhere('description', 'like', '%' . $search . '%')
                ->orWhere('article_number', 'like', $search . '%');
        }

        $products = $this->executeQuery($queryBuilder, $order, $dir);

        $this->fillProductsDiscountAndStockInfo($products);
        return $products;
    }

    /**
     * @param Request $request
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     * @throws \App\Exceptions\ApiService\ApiTokenExpired
     */
    public function getItemsFormCategory($order, $dir, $slug, $filters)
    {
        $queryBuilder = $this->getQueryBuilder();
        $queryBuilder->whereNull('products.parent');

        if ($slug == 'transfers') {
            if (isset(session('user')->customer_id)) {
                $queryBuilder->where('products.customer_id', '=', session('user')->customer_id);
            }
        }
        error_log('$slug: ' . $slug);
        $queryBuilder = $this->filter($queryBuilder, $slug, $filters);

        $products = $this->executeQuery($queryBuilder, $order, $dir);

        $this->fillProductsDiscountAndStockInfo($products);

        return $products;
    }

    /**
     * @param $products
     * @return \Illuminate\Support\Collection
     */
    public function getRelatedCategories($products)
    {
        $products->map(function ($product) {
            $this->categoriesId[] = $product->category_id;
        });

        return Category::whereIn('id', $this->categoriesId)
            ->get(['id', 'name', 'slug']);
    }

    /**
     * @param string $search
     * @param null $categories
     * @param string $order
     * @param string $dir
     * @param $filters
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     * @throws \App\Exceptions\ApiService\ApiTokenExpired
     */
    public function getProductsBySearch(string $search, $categories = null, $order = 'name', $dir = 'asc', $filters = [])
    {
        $query = $this->getQueryBuilder();

        $query->where(function ($query) use ($search) {
            $query->where('name', 'like', '%'.$search.'%')
                ->orWhere('description', 'like', "%$search%")
                ->orWhere('article_number', 'like', "%$search%");
        });

        $query->when($categories, function ($query) use ($categories){
            return $query->whereIn('products.category_id', $categories);
        });

        $query->distinct();

        $productsIds = $query->get('products.id')->toArray();

        $this->idsProducts = array_column($productsIds,'id');

        $order = in_array($order, ['name', 'price']) ? $order : 'name';
        $dir = in_array($dir, ['asc', 'desc']) ? $dir : 'asc';
        $query->orderBy('isFavorite', 'desc');
        $query->orderBy($order, $dir);

        $this->filterProducts($filters,$query);

        $products = $query->paginate($this->paginate, ['products.*', \DB::raw('IF(wishlists.wishlist_id, 1, NULL) as isFavorite')]);

        $this->fillProductsDiscountAndStockInfo($products);

        return $products;
    }

    /**
     * @param $filters
     * @param $query
     */
    public function filterProducts($filters, $query)
    {
        if ($filters) {
            foreach ($filters as $key => $filter) {
                // !empty($filter['param_id'])
                if ($filter['param_id']  || !empty($filter['param_value']) || (!empty($filter['min']) && !empty($filter['max']))) {
                    $paramModel = Parameter::find($filter['param_id']);
                    if ($paramModel->isListType()) {
                        if (count($filter) > 1) {
                            $query = $query->leftJoin(
                                "product_category_parameters as pcp$key",
                                function ($join) use ($key, $filter) {
                                    $join->on("pcp$key.product_id", '=', 'products.id')
                                        ->where("pcp$key.parameter_id", $filter['param_id']);
                                }
                            );
                            $query = $query->where(function ($query) use ($key, $filter) {
                                foreach ($filter as $item) {
                                    if (is_array($item)) {
                                        $query->orWhere("pcp$key.value", $item['param_value']);
                                    }
                                }
                            });
                        }
                    } elseif ($paramModel->isTextType() && !empty($filter['param_value'])) {
                        $query = $query->leftJoin(
                            "product_category_parameters as pcp$key",
                            function ($join) use ($key, $filter) {
                                $join->on("pcp$key.product_id", '=', 'products.id')
                                    ->where("pcp$key.parameter_id", $filter['param_id']);
                            }
                        )
                            ->where("pcp$key.value", 'like', '%' . $filter['param_value'] . '%');
                    } elseif ($paramModel->isNumberType()) {
                        $query = $query->leftJoin(
                            "product_category_parameters as pcp$key",
                            function ($join) use ($key, $filter) {
                                $join->on("pcp$key.product_id", '=', 'products.id')
                                    ->where("pcp$key.parameter_id", $filter['param_id']);
                            }
                        )
                            ->whereRaw("pcp$key.value >= ".$filter['min']." and pcp$key.value <= " . $filter['max']);
                    }
                }
            }
        }
    }

    /**
     * @return Product|\Illuminate\Database\Query\Builder
     */
    private function getQueryBuilder()
    {
        $ids = [];
        if (Helper::authUser()) {
            $wishlistCats = $this->getWishlistCategories();
            $ids = $wishlistCats->pluck('id');
        }

        return $this->productModel->leftJoin('wishlists', function ($join) use ($ids) {
            $join->on('wishlists.product_primary_id', '=', 'products.primary_id')
                ->whereNull('products.parent')
                ->whereIn('wishlists.wishlist_id', $ids);
        });
    }

    /**
     * @return WishlistCategory[]|\Illuminate\Database\Eloquent\Builder[]|\Illuminate\Database\Eloquent\Collection
     */
    private function getWishlistCategories()
    {
        $wishlistCats = WishlistCategory::where('wishlist_category.archived', WishlistCategory::UNARCHIVED);
        if (Helper::isSeller()) {
            $wishlistCats = $wishlistCats->whereUserType(Wishlist::USER_TYPE_SELLER);
        } else {
            $customer = CrmCustomer::where('primary_id', session('user')->customer_id)->firstOrFail();

            $wishlistCats = $wishlistCats->where(function ($q) use ($customer) {
                $q->where(function ($q) {
                    $q->where('wishlist_category.user_type', Wishlist::USER_TYPE_USER);
                    $q->where('wishlist_category.user_id', Wishlist::getCurrentUserId());
                })
                ->orWhereHas('companies', function ($q) use ($customer) {
                    $q->where('crm_companies.id', $customer->company_id)
                        ->where('wishlist_category.published', WishlistCategory::PUBLISHED);

                })
                ->orWhereHas('contacts', function ($q) {
                    $q->where('crm_contacts.primary_id', Wishlist::getCurrentUserId())
                        ->where('wishlist_category.published', WishlistCategory::PUBLISHED);
                });
            });
        }

        return $wishlistCats->get();
    }

    private function executeQuery($queryBuilder, $order, $dir)
    {
        return $queryBuilder
            ->groupBy('products.id')
            ->orderByDesc('isFavorite')
            ->orderBy($order, $dir)
            ->paginate($this->paginate, ['products.*', \DB::raw('MAX(wishlists.wishlist_id) as isFavorite')]);
    }

    private function filter($queryBuilder, $slug, $filters)
    {
        if ($slug == Product::TOOL_TYPE || $slug == Product::MATERIAL_TYPE || $slug == Product::CLOTHES_TYPE || $slug == Product::TRANSFERS_TYPE) {
            $categories = Category::with('childrenRecursive')
                ->whereNull('parent_id')
                ->where('type', $slug)
                ->get();
            $ids = [];
            foreach ($categories as $category) {
                $ids = array_merge($ids, $category->childrenAndSelfIds());
            }
        } else {
            $category = is_numeric($slug) ?
                Category::with('childrenRecursive')->find($slug) :
                Category::with('childrenRecursive')
                    ->where('slug', $slug)->first();

            $ids = $category->childrenAndSelfIds();
        }
        $this->filterProducts($filters, $queryBuilder);

        return $queryBuilder->whereIn('products.category_id', $ids);
    }

    /**
     * @param $products
     * @throws \App\Exceptions\ApiService\ApiTokenExpired
     */
    protected function fillProductsDiscountAndStockInfo($products): void
    {
        if (Helper::authUser() && !Helper::withoutClient()) {
            $productInfo = $this->apiService->getInventoryItems(
                session('token'),
                implode(',', $products->pluck('primary_id')->toArray())
            );
            $this->fillInfoFromApi($productInfo, $products);
        }
    }

    /**
     * @param        $products
     * @param string $primaryId
     *
     * @return array
     * @throws ApiTokenExpired
     */
    public function getInfoForProductPageAndFillInfo($products, string $primaryId): ?object
    {
        if (Helper::authUser() && !Helper::withoutClient()) {
            $productInfo = $this->apiService->getInfoForProductPage(
                session('token'),
                implode(',', $products->pluck('primary_id')->toArray()),
                $primaryId
            );
            if (empty($productInfo)) {
                return null;
            }

            $this->fillInfoFromApi($productInfo->items, $products);

            return $productInfo;
        }

        return null;
    }

    /**
     * @param Product $product
     * @param $order_id
     * @throws ApiTokenExpired
     */
    private function fillProductDiscountAndStockInfo(Product $product, $order_id = null): void
    {
        if (Helper::authUser() && !Helper::withoutClient()) {
            $productInfo = $this->apiService->getInventoryItems(
                session('token'),
                $product->primary_id,
                $order_id
            );
            foreach ($productInfo ?? [] as $price) {
                $product->setDiscount($price->discount ?? 0);
                $product->setStock($price->stock ?? 0);
                if (!empty($price->new_price) && (float) $price->new_price != 0) {
                    $product->setPrice($price->new_price);
                }
                if (Helper::showOnlyUserPrice()) {
                    $product->show_only_user_price = true;
                }
            }
        }
    }

    /**
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     * @throws \App\Exceptions\ApiService\ApiTokenExpired
     */
    public function getWithlist()
    {
        if (!Helper::authUser()) return null;

        if (Helper::isSeller()) {
            if (Helper::withoutClient()) return null;

            // Find wishlists that were shared to customer that seller selected.
            // Shared to customer company or any user in this company
            $customer = CrmCustomer::where('primary_id', session('customer_id'))->firstOrFail();

            $wishList = WishlistCategory::where('wishlist_category.archived', WishlistCategory::UNARCHIVED)
                ->where('wishlist_category.published', WishlistCategory::PUBLISHED)
                ->where('wishlist_category.user_type', Wishlist::USER_TYPE_SELLER)
                ->where(function ($q) use ($customer) {
                    $q->whereHas('companies', function ($q) use ($customer) {
                        $q->where('crm_companies.id', $customer->company_id);
                    })
                    ->orWhereHas('contacts', function ($q) use ($customer) {
                        $q->where('crm_contacts.company_id', $customer->company_id);
                    });
                })->get();

            // If customer hasn't wishlist that find wishlist created by current seller
            if (!$wishList->count()) {
                $wishList = WishlistCategory::where('wishlist_category.archived', WishlistCategory::UNARCHIVED)
                    ->where('wishlist_category.published', WishlistCategory::PUBLISHED)
                    ->where('wishlist_category.user_type', Wishlist::USER_TYPE_SELLER)
                    ->where('wishlist_category.user_id', Wishlist::getCurrentUserId());
            }
        } else {
            $customer = CrmCustomer::where('primary_id', session('user')->customer_id)->firstOrFail();

            // Find wishlist created by current user, shared on the user company or shared on current user contact
            $wishList = WishlistCategory::where('wishlist_category.archived', WishlistCategory::UNARCHIVED)
                ->where(function ($q) use ($customer) {
                    $q->where(function ($q) {
                        $q->where('wishlist_category.user_type', Wishlist::USER_TYPE_USER)
                            ->where('wishlist_category.user_id', Wishlist::getCurrentUserId());
                    })
                    ->orWhereHas('companies', function ($q) use ($customer) {
                        $q->where('crm_companies.id', $customer->company_id)
                            ->where('wishlist_category.published', WishlistCategory::PUBLISHED);

                    })
                    ->orWhereHas('contacts', function ($q) {
                        $q->where('crm_contacts.primary_id', Wishlist::getCurrentUserId())
                            ->where('wishlist_category.published', WishlistCategory::PUBLISHED);
                    });
                })->get();
        }

        $products = Product::leftJoin('wishlists', function ($join) {
            $join->on('wishlists.product_primary_id', '=', 'products.primary_id');
        })
            ->orWhere(function ($q) use ($wishList) {
                $q->whereIn('wishlists.wishlist_id', $wishList->pluck('id'));
            })
            ->orderBy('products.price')
            ->groupBy('products.id')
            ->paginate($this->paginate, [
                'products.*',
                \DB::raw('MAX(wishlists.wishlist_id) as isFavorite')
            ]);
        $this->fillProductsDiscountAndStockInfo($products);

        return $products;
    }

    /**
     * @return mixed
     */
    public function getWishListCategoryByUserId($showAll = false)
    {
        $wishlistCategory = WishlistCategory::with('contacts');

        if (Helper::isSeller() && $showAll) {
            $wishlistCategory = $wishlistCategory->whereHas('companies');
        }

        return $wishlistCategory->orWhere(function ($q) {
            $q->where('user_id', Wishlist::getCurrentUserId());
            $q->where('user_type', Wishlist::getCurrentUserType());
        })->get();
    }


    /**
     * @param string $listName
     * @return LengthAwarePaginator
     * @throws ApiTokenExpired
     */
    public function findProductByWishListId(string $wishlistById, array $params = []): LengthAwarePaginator
    {
        $params = $this->validateListParams($params);

        $search = $params['search'] ?? null;

        $wishListId = WishlistCategory::where('id', $wishlistById)->orWhere(function ($q) use ($wishlistById) {
            $q->hasContacts($wishlistById);
        })->first();

        $products = Product::leftJoin('wishlists', function ($join) use ($wishListId) {
            $join->on('wishlists.product_primary_id', '=', 'products.primary_id')
                ->where('wishlists.wishlist_id', $wishListId->id);
        })
            ->when($search, function ($query) use ($search) {
                $query->where('products.name', 'like', '%' . $search . '%');
            })
            ->whereNotNull('wishlists.id')
            ->orderBy('products.price')
            ->paginate($params['limit'], [
                'products.*',
                'wishlists.id as isFavorite',
            ]);

        $this->fillProductsDiscountAndStockInfo($products);

        return $products;
    }

    /**
     * @param array $ids
     * @return array
     */
    public function getIndexBoxInfo(array $ids): array
    {
        $slugs = [];
        foreach (Category::find($ids) as $category) {
            $slugs[$category->id] = $category->slug ?? $category->id;
        }
        return $slugs;
    }

    /***
     * @param string $searchString
     */
    private function saveRequestToDB(string $searchString): void
    {
        $this->searchModel->user_id = Helper::authUser() ? $this->wishlistModel::generateUserId() : null;
        $this->searchModel->search = $searchString;
        $this->searchModel->save();
    }

    /**
     * @param $productInfo
     * @param $products
     *
     * @return void
     */
    protected function fillInfoFromApi($productInfo, $products): void
    {
        if (!empty($productInfo)) {
            foreach ($productInfo as $price) {
                $product = $products->where('primary_id', $price->id)->first();
                if ($product) {
                    $product->setDiscount($price->discount ?? 0);
                    $product->setStock($price->stock ?? 0);

                    if (!empty($price->new_price) && (float)$price->new_price != 0) {
                        $product->setPrice($price->new_price);
                    }

                    if (Helper::showOnlyUserPrice()) {
                        $product->show_only_user_price = true;
                    }
                }
            }
        }
    }
}
