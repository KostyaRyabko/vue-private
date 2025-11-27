<?php

namespace App\Http\Controllers\Ajax;

use App\Helpers\Helper;
use App\Models\Category;
use App\Services\CategoryService;
use App\Services\CRM\SettingsService;
use \Illuminate\Http\JsonResponse;

class DashboardController
{
    /**
     * @param CategoryService $categoryService
     *
     * @return JsonResponse
     */
    public function index(CategoryService $categoryService, SettingsService $settingsService): JsonResponse
    {
        $categories = $categoryService->getForDashboardHardcode();

        return response()->json([
            'name' => session()->get('user')->name ?? null,
            'blockedText' => Helper::getBlockedText(),
            'shopMessages' => $settingsService->getActiveMessages(),
            'categories' => $categories->map(
                function (Category $cat) use ($categoryService) {
                    $cat = translateItem($cat);

                    return [
                        'id' => $cat->id,
                        'slug' => $cat->slug,
                        'name' => $cat->name,
                        'image' => $categoryService->getCategoryImage($cat, false),
                        'url' => route(locale() . '.shop-category', $cat->getUriParameters())
                    ];
                }
            ),
        ]);
    }
}
