<?php

namespace App\Http\Controllers\Ajax;

use App\Helpers\Helper;
use App\Http\Requests\WishlistSearchRequest;
use App\Models\Wishlist;
use App\Models\WishlistCategory;
use App\Services\Lists\WishlistCompaniesService;
use App\Services\Lists\WishlistService as WishlistListService;
use App\Services\ProductService;
use App\Services\WishlistService;
use Illuminate\Http\Request;
use \Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

class WishlistCategoryController
{
    /**
     * @var WishlistService
     */
    private $wishlistService;
    /**
     * @var ProductService
     */
    private $productService;

    /**
     * @var Wishlist
     */
    public $wishlistModel;

    /**
     * @var WishlistCategory
     */
    private $wishlistCategory;

    /**
     * @var WishlistListService
     */
    private $wishlistListService;

    /**
     * @var WishlistCompaniesService
     */
    private $wishlistCompaniesService;

    /**
     * WishlistController constructor.
     * @param WishlistService $wishlistService
     * @param ProductService $productService
     * @param Wishlist $wishlistModel
     * @param WishlistCategory $wishlistCategory
     * @param WishlistListService $wishlistListService
     * @param WishlistCompaniesService $wishlistCompaniesService
     */
    public function __construct(
        WishlistService $wishlistService,
        ProductService $productService,
        Wishlist $wishlistModel,
        WishlistCategory $wishlistCategory,
        WishlistListService $wishlistListService,
        WishlistCompaniesService $wishlistCompaniesService
    ) {
        $this->wishlistService = $wishlistService;
        $this->productService = $productService;
        $this->wishlistModel = $wishlistModel;
        $this->wishlistCategory = $wishlistCategory;
        $this->wishlistListService = $wishlistListService;
        $this->wishlistCompaniesService = $wishlistCompaniesService;
    }

    /**
     * @param WishlistSearchRequest $request
     * @return JsonResponse
     */
    public function list(WishlistSearchRequest $request): JsonResponse
    {
        $categories = $this->wishlistListService->list($request->all());

        return response()->json([
            'success' => true,
            'categories' => $categories->items(),
            'total' => $categories->total(),
            'users' => $this->wishlistListService->getUsersWithIdKeys(),
        ], 200);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function changePublished(Request $request): JsonResponse
    {
        $validator = Validator::make($request->post(), [
            'id' => 'required'
        ]);

        if ($validator->fails()){
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ]);
        }

        $wishlist = WishlistCategory::find($request->post('id'));
        if ($wishlist->published === WishlistCategory::UNPUBLISHED
            && !$wishlist->getProductsCount()) {
            return response()->json([
                'success' => false,
                'error' => 'empty_product_list',
            ]);
        }

        $this->wishlistService->changePublish($wishlist);

        return response()->json([
            'success' => true,
        ]);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function changeArchived(Request $request): JsonResponse
    {
        $validator = Validator::make($request->post(), [
            'id' => 'required'
        ]);

        if ($validator->fails()){
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ]);
        }

        $wishlist = WishlistCategory::find($request->post('id'));
        $this->wishlistService->changeArchive($wishlist);

        return response()->json([
            'success' => true,
        ]);
    }

    /**
     * @param int $id
     * @param Request $request
     * @return JsonResponse
     */
    public function getSettings(int $id, Request $request): JsonResponse
    {
        $wishlist = $this->wishlistCategory::whereUserType($this->wishlistModel::USER_TYPE_SELLER)->find($id);

        if (!$wishlist) {
            return response()->json([
                'success' => false,
            ]);
        }

        $companies = $this->wishlistCompaniesService->list($request->all());
        $selectedCompany = $wishlist->companies()->allRelatedIds()->toArray();
        $selectedContact = $wishlist->contacts()->allRelatedIds()->toArray();

        $companiesFormat = $this->wishlistCompaniesService->formatBySelected($companies, $selectedCompany, $selectedContact);

        return response()->json([
            'success' => true,
            'wishlist' => $wishlist,
            'companies' => $companiesFormat,
            'total' => $companies->total(),
            'selectedCompany' => $selectedCompany,
            'selectedContact' => $selectedContact,
        ], 200);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function getCompanies(Request $request): JsonResponse
    {
        $companies = $this->wishlistCompaniesService->list($request->all());
        $companiesFormat = $this->wishlistCompaniesService->formatBySelected($companies);

        return response()->json([
            'success' => true,
            'companies' => $companiesFormat,
            'total' => $companies->total(),
        ], 200);
    }

    /**
     * @return JsonResponse
     */
    public function getAllCompaniesIds(): JsonResponse
    {
        $ids = $this->wishlistCompaniesService->getIds();

        return response()->json([
            'success' => true,
            'ids' => $ids['companyIds'],
        ], 200);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function create(Request $request): JsonResponse
    {
        $validator = Validator::make($request->post(), [
            'name' => 'required|max:255|min:2'
        ]);

        if ($validator->fails()){
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ]);
        }

        $wishlist = $this->wishlistService->create($request);

        return response()->json([
            'success' => true,
            'wishlist' => $wishlist,
        ]);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function update(Request $request): JsonResponse
    {
        $validator = Validator::make($request->post(), [
            'id' => 'required|integer',
            'name' => 'required|max:255|min:2',
        ]);

        if ($validator->fails()){
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ]);
        }

        $wishlist = $this->wishlistCategory::whereUserType($this->wishlistModel::getCurrentUserType())
            ->find($request->post('id'));

        if (!$wishlist) {
            return response()->json([
                'success' => false,
            ]);
        }

        $wishlist->update(['name' => $request->post('name')]);

        if ($request->has('contactsData')) {
            $wishlist->contacts()->detach();
            $wishlist->contacts()->attach($request->post('contactsData'));
        }

        if ($request->has('companiesData')) {
            $wishlist->companies()->detach();
            $wishlist->companies()->attach($request->post('companiesData'));
        }

        return response()->json([
            'success' => true,
            'wishlist' => $wishlist,
        ]);
    }

    public function listByCreator(Request $request): JsonResponse
    {
        $params = $request->all();
        $params['sort'] = 'name';
        $params['order'] = 'asc';
        $params['limit'] = 0;
        $categories = $this->wishlistListService->list($params);

        $categoriesByType = [
            'my' => [],
            'cot' => [],
        ];

        $selectedWishlistCategories = [];
        if ($request->has('product_id')) {
            $selectedWishlistCategories = $this->wishlistService->getUserWishlistCategoryIdsByProductId($request->get('product_id'));
        }

        $currentUserId = $this->wishlistModel::getCurrentUserId();
        $currentUserType = $this->wishlistModel::getCurrentUserType();
        foreach ($categories as $category) {
            $category->checked = in_array($category->id, $selectedWishlistCategories);

            if ($currentUserType === Wishlist::USER_TYPE_USER && $request->has('product_id')) {
                $categoriesByType['my'][] = $category;
            } elseif ($category->user_id == $currentUserId) {
                $categoriesByType['my'][] = $category;
            } else {
                $categoriesByType['cot'][] = $category;
            }
        }

        return response()->json([
            'success' => true,
            'categories' => $categoriesByType,
        ], 200);
    }

    /**
     * @param WishlistSearchRequest $request
     * @return JsonResponse
     */
    public function shared(WishlistSearchRequest $request): JsonResponse
    {
        $categories = $this->wishlistListService->sharedList($request->all());

        return response()->json([
            'success' => true,
            'categories' => $categories->items(),
            'total' => $categories->total(),
            'users' => $this->wishlistListService->getUsersWithIdKeys(),
            'filterUserList' => $this->wishlistListService->getUsersWithIdKeysAndMe(),
        ], 200);
    }

    /**
     * @param WishlistSearchRequest $request
     * @return JsonResponse
     */
    public function archived(WishlistSearchRequest $request): JsonResponse
    {
        $categories = $this->wishlistListService->listArchived($request->all());

        return response()->json([
            'success' => true,
            'categories' => $categories->items(),
            'total' => $categories->total(),
            'real_total' => $this->wishlistListService->listArchived()->total(),
            'users' => $this->wishlistListService->getUsersWithIdKeys(),
            'filterUserList' => $this->wishlistListService->getUsersWithIdKeysAndMe(),
        ], 200);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function copyWishlistCategory(Request $request): JsonResponse
    {
        if (!$request->has('id')
            || $this->wishlistModel->getCurrentUserType() !== $this->wishlistModel::USER_TYPE_USER) {
            return response()->json([
                'success' => false,
            ]);
        }

        $wishlist = $this->wishlistCategory->whereId($request->post('id'))->firstOrFail();
        if (!$wishlist) {
            return response()->json([
                'success' => false,
            ]);
        }

        $copyWishlist = $this->wishlistService->copyWishlistCategory($wishlist);

        return response()->json([
            'success' => true,
            'wishlist' => $copyWishlist,
        ]);
    }

    /**
     * @param int $id
     * @return JsonResponse
     */
    public function getInfo(int $id): JsonResponse
    {
        $wishlist = $this->wishlistCategory->whereId($id)->firstOrFail();
        if (!$wishlist) {
            return response()->json([
                'success' => false,
            ]);
        }

        return response()->json([
            'success' => true,
            'wishlist' => $wishlist,
        ]);
    }
}
