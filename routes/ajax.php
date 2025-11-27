<?php

use App\Http\Controllers\Ajax\Contacts\ContactsController;
use App\Http\Controllers\Ajax\DashboardController;
use App\Http\Controllers\Ajax\AuthController;
use App\Http\Controllers\Ajax\DriverOrderController;
use App\Http\Controllers\Ajax\EconomyController;
use App\Http\Controllers\Ajax\Object\ObjectsController;
use App\Http\Controllers\Ajax\ProductajaxController;
use App\Http\Controllers\Ajax\StatisticController;
use App\Http\Controllers\Ajax\User\AuthController as UserAuthController;
use App\Http\Controllers\Ajax\MovingToolsController;
use App\Http\Controllers\Ajax\WishlistCategoryController;
use App\Http\Controllers\Ajax\WishlistController;
use App\Http\Controllers\Ajax\UserController;
use App\Http\Controllers\CartController;

Route::middleware(['ieBrowser'])->group(function () {
    Route::prefix('dashboard')->group(function () {
        Route::multilingual('', [DashboardController::class, 'index']);
    });

    Route::prefix('productlist')->group(function () {
        Route::get('{slug?}', [ProductajaxController::class, 'product']);
        Route::post('variation', [ProductajaxController::class, 'getVariationProduct']);
    });
});

Route::middleware(['setDefaultUser', 'userHasToken'])->group(function () {
    Route::prefix('driver-order')->group(function () {
        Route::get('ready-orders', [DriverOrderController::class, 'getReadyOrders']);
        Route::get('drivers', [DriverOrderController::class, 'getDrivers']);
        Route::post('assign-orders-bulk', [DriverOrderController::class, 'assignOrdersBulk']);
    });

    Route::prefix('wishlist-category')->group(function () {
        Route::get('list', [WishlistCategoryController::class, 'list']);
        Route::multilingual('shared', [WishlistCategoryController::class, 'shared']);
        Route::multilingual('archived', [WishlistCategoryController::class, 'archived']);
        Route::get('list-by-creator', [WishlistCategoryController::class, 'listByCreator']);

        Route::get('{id}', [WishlistCategoryController::class, 'getInfo'])->where('id', '[0-9]+');
        Route::post('publish', [WishlistCategoryController::class, 'changePublished']);
        Route::post('archive', [WishlistCategoryController::class, 'changeArchived']);

        Route::get('companies', [WishlistCategoryController::class, 'getCompanies']);
        Route::get('companies-ids', [WishlistCategoryController::class, 'getAllCompaniesIds']);
        Route::post('create', [WishlistCategoryController::class, 'create']);
        Route::post('update', [WishlistCategoryController::class, 'update']);

        Route::get('setting/{id}', [WishlistCategoryController::class, 'getSettings']);

        Route::multilingual('copy', [WishlistCategoryController::class, 'copyWishlistCategory'])->method('post');
    });

    Route::prefix('wishlist')->group(function () {
        Route::get('products/{id}', [WishlistController::class, 'products']);

        Route::post('add-product', [WishlistController::class, 'addProduct']);
        Route::post('delete-product', [WishlistController::class, 'deleteProduct']);

        Route::post('add-to-cart', [WishlistController::class, 'addToCart']);
    });

    Route::prefix('contacts')->group(function () {
        Route::get('', [ContactsController::class, 'index']);
        Route::post('', [ContactsController::class, 'createContact']);
        Route::patch('', [ContactsController::class, 'editContact']);
        Route::delete('{id}', [ContactsController::class, 'removeContact']);
        Route::get('{id?}', [ProductajaxController::class, 'getContactSizes']);
        Route::post('storeSize', [ProductajaxController::class, 'storeSize']);
        Route::post('update', [ProductajaxController::class, 'storeListSizes']);
    });

    Route::prefix('user')->group(function () {
        Route::get('current', [UserController::class, 'current']);
        Route::get('info', [UserController::class, 'getInfo']);
        Route::get('contact/{id}', [UserController::class, 'getContact']);
        Route::patch('company', [UserController::class, 'updateCompany']);
        Route::post('change-password', [UserAuthController::class, 'changePassword']);
    });

    Route::prefix('moving-tools')->group(function () {
        Route::get('{id}', [MovingToolsController::class, 'index']);
        Route::post('{id}', [MovingToolsController::class, 'move']);
    });

    Route::prefix('economy')->group(function () {
        Route::get('', [EconomyController::class, 'list']);
    });

    Route::prefix('statistic')->group(function () {
        Route::get('', [StatisticController::class, 'index']);
    });
    Route::prefix('cart')->name('cart.')->group(function () {
        Route::multilingual('empty-cart', [CartController::class, 'emptyCart'])->name('emptyCart')->method('post');
    });

    Route::prefix('objects')->group(function () {
        Route::multilingual('', [ObjectsController::class, 'index']);
        Route::multilingual('contacts-data', [ObjectsController::class, 'contacts']);
        Route::multilingual('archived', [ObjectsController::class, 'archivedList']);
        Route::post('', [ObjectsController::class, 'createObject']);
        Route::patch('', [ObjectsController::class, 'updateObject']);
        Route::post('close/{id}', [ObjectsController::class, 'closeObject']);
        Route::post('restore/{id}', [ObjectsController::class, 'restoreObject']);
        Route::post('move', [ObjectsController::class, 'moveObjectPost']);
    });
});

Route::prefix('auth')->group(function () {
    Route::post('welcome/{token}', [AuthController::class, 'welcome']);
    Route::post('login-token/{token}', [AuthController::class, 'tokenLogin']);
    Route::multilingual('/forgot-password-ajax', [AuthController::class, 'resetPasswordAjax'])->method('post')->name('ajax-auth-forgot-password');
    Route::multilingual('/login-ajax', [AuthController::class, 'ajaxLogin'])->name('ajax-auth-login')->method('post');
});
