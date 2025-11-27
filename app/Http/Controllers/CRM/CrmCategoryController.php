<?php
declare(strict_types=1);

namespace App\Http\Controllers\CRM;

use App\Http\Controllers\Controller;
use App\Models\CRM\CrmCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * CrmCategoryController
 */
class CrmCategoryController extends Controller
{
    /**
     * @param Request $request
     * @return RedirectResponse
     */
    public function saveCategory(Request $request): RedirectResponse
    {
        // TODO надо оно еще или нет

        if ($request->category !== '') {
            CrmCategory::create([
                'name' => $request->category,
                'parent_id' => $request->parentCategoryId ?? null
            ]);
        }

        return back();
    }
}
