<?php

namespace App\Http\View\Composers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BreadcrumbsComposer
{
    /**
     * @var Category
     */
    private $category;

    public function __construct(Category $category)
    {
        $this->category = $category;
    }

    /**
     * @param View $view
     */
    public function compose(View $view): void
    {
        $breadcrumbs = collect();
        if (request()->slug == Product::TOOL_TYPE || request()->slug == Product::MATERIAL_TYPE || request()->slug == Product::CLOTHES_TYPE || request()->slug == Product::TRANSFERS_TYPE) {
            $breadcrumbs->push($this->createMainCategory(new Category(['name' => request()->slug, 'type' => request()->slug])));
        }

        if (Str::contains(request()->route()->getName(), 'shop-category') && !empty(request()->slug)) {
            if (request()->slug != Product::TOOL_TYPE && request()->slug != Product::MATERIAL_TYPE && request()->slug != Product::CLOTHES_TYPE && request()->slug != Product::TRANSFERS_TYPE) {
                $category = is_numeric(last(request()->segments())) ?
                    translateItem($this->category
                    ->with('parent')
                    ->where('id', last(request()->segments()))
                    ->first()) :
                    translateItem($this->category
                        ->with('parent')
                        ->where('slug', last(request()->segments()))
                        ->first());
                $breadcrumbs->push($this->createMainCategory(new Category(['name' => $category->type, 'type' => $category->type])));

                if ($parent = $category->parent) {
                    if ($preParent = $parent->parent) {
                        $breadcrumbs->push(translateItem($preParent));
                    }
                    $breadcrumbs->push(translateItem($parent));
                }
                $breadcrumbs->push($category);
            }
        } elseif (Str::contains(request()->route()->getName(), 'shop-product') && !empty(request()->slug)) {
            $product = is_numeric(request()->slug) ?
                Product::find(request()->slug) :
                Product::where('slug', request()->slug)
                    ->first();
                $category = translateItem($product->category);

                $breadcrumbs->push($this->createMainCategory($category));

                if ($parent = $category->parent) {
                    if ($preParent = $parent->parent) {
                        $breadcrumbs->push(translateItem($preParent));
                    }
                    $breadcrumbs->push(translateItem($parent));
                }
                $breadcrumbs->push($category);

            $breadcrumbs->push($product);
        }

        $view->with([
            'breadcrumbs' => $breadcrumbs ?? null
        ]);
    }

    private function createMainCategory($category)
    {
        $mainCategory = clone $category;
        $mainCategory->parent_id = null;
        $mainCategory->name = \Lang::get('navbar.' . $mainCategory->type, [], locale());
        $mainCategory->slug = $mainCategory->type;
        return $mainCategory;
    }
}
