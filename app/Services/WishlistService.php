<?php

namespace App\Services;

use App\Helpers\Helper;
use App\Models\CRM\CrmCustomer;
use App\Models\Product;
use App\Models\Wishlist;
use App\Models\WishlistCategory;
use App\Services\Lists\WishlistCompaniesService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;

/**
 * Class WishlistService
 * @package App\Services
 */
class WishlistService
{
    /**
     * @var Wishlist
     */
    private $wishlistModel;

    private $paginate = 48;

    /**
     * WishlistService constructor.
     * @param Wishlist $wishlistModel
     */
    public function __construct(Wishlist $wishlistModel)
    {
        $this->wishlistModel = $wishlistModel;
    }

    /**
     * @param $productPrimaryId
     * @param $wishlistIdCategory
     */
    public function add($productPrimaryId, $wishlistIdCategory)
    {
        $this->wishlistModel->create([
            'product_primary_id' => $productPrimaryId,
            'user_type' => $this->wishlistModel::getCurrentUserType(),
            'user_id' => $this->wishlistModel::getCurrentUserId(),
            'wishlist_id' => $wishlistIdCategory,
        ]);
    }

    public function changePublish(WishlistCategory $wishlist)
    {
        $wishlist->published = $wishlist->published === WishlistCategory::PUBLISHED
            ? WishlistCategory::UNPUBLISHED
            : WishlistCategory::PUBLISHED;
        $wishlist->update();
    }

    public function changeArchive(WishlistCategory $wishlist)
    {
        $wishlist->archived = $wishlist->archived === WishlistCategory::ARCHIVED
            ? WishlistCategory::UNARCHIVED
            : WishlistCategory::ARCHIVED;
        $wishlist->update();
    }

    public function create(Request $request): WishlistCategory
    {
        $wishList = WishlistCategory::create([
            'user_type' => $this->wishlistModel::getCurrentUserType(),
            'user_id' =>  $this->wishlistModel::getCurrentUserId(),
            'name' => $request->post('name'),
            'published' => Wishlist::getCurrentUserType() === Wishlist::USER_TYPE_SELLER
                ? WishlistCategory::UNPUBLISHED
                : WishlistCategory::PUBLISHED,
        ]);

        if ($request->has('contactsData')) {
            $wishList->contacts()->attach($request->post('contactsData'));
        }
        if ($request->has('companiesData')) {
            $wishList->companies()->attach($request->post('companiesData'));
        }

        return $wishList;
    }

    /**
     * @param $productPrimaryId
     * @throws \Exception
     */
    public function remove($productPrimaryId)
    {
        $this->wishlistModel
            ->whereProductPrimaryId($productPrimaryId)
            ->whereUserId(Wishlist::getCurrentUserId())
            ->whereUserType(Wishlist::getCurrentUserType())
            ->delete();
    }

    /**
     * @param $productPrimaryId
     * @return bool
     */
    public function isFavorite($productPrimaryId)
    {
        if (!Helper::authUser()) return false;

        if (Helper::isSeller()) {
            if (Helper::withoutClient()) return false;

            return $this->wishlistModel
                ->join('wishlist_category', 'wishlists.wishlist_id', '=', 'wishlist_category.id')
                ->whereProductPrimaryId($productPrimaryId)
                ->where("wishlist_category.archived",  WishlistCategory::UNARCHIVED)
                ->where('wishlist_category.user_type', Wishlist::USER_TYPE_SELLER)
                ->exists();
        }

        $customer = CrmCustomer::where('primary_id', session('user')->customer_id)->firstOrFail();
        $sharedList = WishlistCategory::where('archived', WishlistCategory::UNARCHIVED)
            ->where('published', WishlistCategory::PUBLISHED)
            ->where(function ($q) use ($customer) {
                $q->whereHas('companies', function ($q) use ($customer) {
                    $q->where('crm_companies.id', $customer->company_id)
                        ->where('wishlist_category.published', WishlistCategory::PUBLISHED);

                })
                ->orWhereHas('contacts', function ($q) {
                    $q->where('crm_contacts.primary_id', Wishlist::getCurrentUserId())
                        ->where('wishlist_category.published', WishlistCategory::PUBLISHED);
                });
            })->get();

        return $this->wishlistModel
            ->join('wishlist_category', 'wishlists.wishlist_id', '=', 'wishlist_category.id')
            ->whereProductPrimaryId($productPrimaryId)
            ->where("wishlist_category.archived",  WishlistCategory::UNARCHIVED)
            ->where(function ($q) use ($sharedList) {
                $q->where(function ($q) {
                    $q->where('wishlist_category.user_type', Wishlist::USER_TYPE_USER);
                    $q->where('wishlist_category.user_id', Wishlist::getCurrentUserId());
                })
                ->orWhereIn('wishlist_id', $sharedList->pluck('id'));
            })
            ->exists();
    }

    /**
     * @param array $productPrimaryId
     *
     * @return array|false
     */
    public function getFavoriteByIds(array $productPrimaryIds)
    {
        if (!Helper::authUser()) return false;

        if (Helper::isSeller()) {
            if (Helper::withoutClient()) return false;

            return $this->wishlistModel
                ->join('wishlist_category', 'wishlists.wishlist_id', '=', 'wishlist_category.id')
                ->whereIn("product_primary_id",  $productPrimaryIds)
                ->where("wishlist_category.archived",  WishlistCategory::UNARCHIVED)
                ->where('wishlist_category.user_type', Wishlist::USER_TYPE_SELLER)
                ->pluck('product_primary_id')
                ->toArray();
        }

        $customer = CrmCustomer::where('primary_id', session('user')->customer_id)->firstOrFail();
        $sharedList = WishlistCategory::where('archived', WishlistCategory::UNARCHIVED)
            ->where('published', WishlistCategory::PUBLISHED)
            ->where(function ($q) use ($customer) {
                $q->whereHas('companies', function ($q) use ($customer) {
                    $q->where('crm_companies.id', $customer->company_id)
                        ->where('wishlist_category.published', WishlistCategory::PUBLISHED);

                })
                ->orWhereHas('contacts', function ($q) {
                    $q->where('crm_contacts.primary_id', Wishlist::getCurrentUserId())
                        ->where('wishlist_category.published', WishlistCategory::PUBLISHED);
                });
            })->get();

        return $this->wishlistModel
            ->join('wishlist_category', 'wishlists.wishlist_id', '=', 'wishlist_category.id')
            ->whereIn("product_primary_id",  $productPrimaryIds)
            ->where("wishlist_category.archived",  WishlistCategory::UNARCHIVED)
            ->where(function ($q) use ($sharedList) {
                $q->where(function ($q) {
                    $q->where('wishlist_category.user_type', Wishlist::USER_TYPE_USER);
                    $q->where('wishlist_category.user_id', Wishlist::getCurrentUserId());
                })
                ->orWhereIn('wishlist_id', $sharedList->pluck('id'));
            })
            ->pluck('product_primary_id')
            ->toArray();
    }

    /**
     * @param string $productPrimaryId
     * @return array
     */
    public function getUserWishlistCategoryIdsByProductId(string $productPrimaryId): array
    {
        return WishlistCategory::whereHas('wishlists', function ($q) use ($productPrimaryId) {
            $q->where('product_primary_id', '=', $productPrimaryId);
        })
            ->where(function ($q) {
                $q->where('user_id', '=', $this->wishlistModel::getCurrentUserId());
                $q->orWhere('user_type', '=', $this->wishlistModel::USER_TYPE_SELLER);
            })
            ->pluck('id')
            ->toArray();
    }

    /**
     * @return mixed
     */
    public function filterByUser()
    {
        return WishlistCategory::query()->where(function ($query) {
            $query->where(function ($query) {
                $query->where('user_type', $this->wishlistModel->getCurrentUserType())
                    ->where('user_id', $this->wishlistModel->getCurrentUserId());
            });
            $query->orWhere(function ($query) {
                $query->where("published", WishlistCategory::PUBLISHED);
                $query->where(function ($query) {
                    $query->whereHas('contacts', function ($q) {
                        $q->where('user_wishlist_categories.userable_id', $this->wishlistModel->getCurrentUserId());
                    });
                    $query->orWhereHas('companies', function ($q) {
                        $q->where('user_wishlist_categories.userable_id',$this->wishlistModel->getCurrentUserId());
                    });
                    $query->orWhereHas('companies', function ($query) {
                        $query->join('crm_customers', 'crm_customers.company_id', '=', 'crm_companies.id');
                        $query->where('crm_customers.primary_id', session()->get('user')->customer_id);
                    });
                });
            });
        });
    }

    /**
     * @param $products
     * @return Collection
     */
    public function getFavoriteProducts($products): Collection
    {
        return $this->wishlistModel
            ->whereUserId(Wishlist::getCurrentUserId())
            ->whereUserType(Wishlist::getCurrentUserType())
            ->whereIn('product_primary_id', $products->pluck('primary_id'))
            ->get();
    }

    /**
     * @return Collection
     */
    public function getAllCustomers(): Collection
    {
        return CrmCustomer::with([
            'company:id,name',
            'company.contacts:id,name,company_id,primary_id'
        ])
            ->whereNotNull('primary_id')
            ->where('primary_id', '!=', 1)
            ->get([
                'id',
                'primary_id',
                'name',
                'company_id'
            ]);
    }

    /**
     * @param WishlistCategory $wishlist
     * @return WishlistCategory
     */
    public function copyWishlistCategory(WishlistCategory $wishlist): WishlistCategory
    {
        $userId = $this->wishlistModel->getCurrentUserId();
        $userType = $this->wishlistModel::USER_TYPE_USER;

        $copyWishlist = new WishlistCategory();
        $copyWishlist->user_id = $userId;
        $copyWishlist->user_type = $userType;
        $copyWishlist->name = $wishlist->name . ' (' . __('wishlist.copy') . ')';
        $copyWishlist->save();

        $wishlist->load('wishlists');
        foreach ($wishlist->wishlists as $product) {
            Wishlist::create(
                [
                    'product_primary_id' => $product->product_primary_id,
                    'user_id' => $userId,
                    'user_type' => $userType,
                    'wishlist_id' => $copyWishlist->id
                ]
            );
        }

        return $copyWishlist;
    }

    /**
     * @param array $products
     * @return bool
     * @throws \App\Exceptions\ApiService\ApiTokenExpired
     */
    public function addToCart(array $products): bool
    {
        $cartService = resolve(CartService::class);
        $productService = resolve(ProductService::class);
        foreach ($products as $productItem) {
            $product = $productService->getAndFillProductByPrimaryId($productItem['primary_id']);
            if (!$product) continue;

            $cartItemData = $product->toArray();
            $cartItemData['qty'] = $productItem['quantity'];

            if ($product->show_only_user_price && $product->belstroj_price !== null) {
                $cartItemData['price'] = $product->belstroj_price;
                $cartItemData['discount'] = 0;
            } else {
                $cartItemData['discount'] = $product->getDiscount();
            }

            $cartService->addProduct($cartItemData);
        }

        return true;
    }
}
