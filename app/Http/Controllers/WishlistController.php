<?php

namespace App\Http\Controllers;

use App\Exceptions\ApiService\ApiTokenExpired;
use App\Helpers\Helper;
use App\Http\Requests\CreateWishlistRequest;
use App\Http\Requests\WishlistSearchRequest;
use App\Models\CRM\Contact;
use App\Models\User;
use App\Models\Wishlist;
use App\Models\WishlistCategory;
use App\Queries\DTO\WishlistSearchDto;
use App\Queries\WishlistQuery;
use App\Services\Lists\WishlistCompaniesService;
use App\Services\Lists\WishlistService as WishlistListService;
use App\Services\ProductService;
use App\Services\WishlistService;
use Auth;
use Exception;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

/**
 * Class WishlistController
 * @package App\Http\Controllers
 */
class WishlistController extends Controller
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

    public function index()
    {
        return view('wishlist.index');
    }

    /**
     * @return View
     */
    public function shared(): View
    {
        return view('wishlist.index');
    }

    /**
     * @return View
     */
    public function archived(): View
    {
        return view('wishlist.index');
    }

    /**
     * @param Request $request
     * @return View
     */
    public function create(Request $request): View
    {
        return view('wishlist.index');
    }

    /**
     * @param int $id
     * @return Application|Factory|View|\Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function page(int $id)
    {
        if (Helper::isSeller()) {
            $wishlistCategory = $this->wishlistCategory::whereUserType($this->wishlistModel::USER_TYPE_SELLER)->find($id);
        } else {
            $wishlistCategory = $this->wishlistService->filterByUser()->find($id);
        }

        if (!$wishlistCategory) {
            return redirect(route(locale() . '.wishlist'));
        }

        return view('wishlist.index');
    }

    /**
     * @param int $id
     * @param Request $request
     * @return Application|Factory|View|\Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function setting(int $id, Request $request)
    {
        $wishlistCategory = $this->wishlistCategory::whereUserType($this->wishlistModel::USER_TYPE_SELLER)->find($id);

        if (!$wishlistCategory) {
            return redirect(route(locale() . '.wishlist'));
        }

        return view('wishlist.index');
    }


    /**
     * @param int $id
     * @return Application|Factory|View|\Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function cartPage(int $id)
    {
        if (Helper::isSeller()) {
            $wishlistCategory = $this->wishlistCategory::whereUserType($this->wishlistModel::USER_TYPE_SELLER)->find($id);
        } else {
            $wishlistCategory = $this->wishlistService->filterByUser()->find($id);
        }

        if (!$wishlistCategory || !$wishlistCategory->published || !$wishlistCategory->wishlists->count()) {
            return redirect(route(locale() . '.wishlist'));
        }

        return view('wishlist.index');
    }
}
