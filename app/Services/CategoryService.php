<?php

namespace App\Services;

use App\Models\Category;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class CategoryService
{
    /**
     * @param Category $category
     * @param bool     $returnDefaultImage
     *
     * @return string|null
     */
    public function getCategoryImage(Category $category, bool $returnDefaultImage = true): ?string
    {
        if ($category->image) {
            return $category->image;
        }

        if ($category->parent_id) {
            return $this->getCategoryImage(Category::find($category->parent_id), $returnDefaultImage);
        }

        return $returnDefaultImage ? url('images/default-product-img.png') : null;
    }

    /**
     * @return Category[]|Builder[]|Collection
     */
    public function getForDashboardHardcode()
    {
        return Category::where([
            'name' => 'LIft',
            'type' => 'tool',
        ])->orWhere(function (Builder $q) {
            $q->where('name', 'Handverktyg');
            $q->where('type', 'material');
        })->orWhere(function (Builder $q) {
            $q->where('name', 'Skär, slip, såg & borr');
            $q->where('type', 'material');
        })->orWhere(function (Builder $q) {
            $q->where('name', 'Tejp, Säckar, Beslag, Plast, Papp');
            $q->where('type', 'material');
        })->orWhere(function (Builder $q) {
            $q->where('name', 'Skyddsutrustning');
            $q->where('type', 'material');
        })->orWhere(function (Builder $q) {
            $q->where('name', 'Karminfästning');
            $q->where('type', 'material');
        })->orWhere(function (Builder $q) {
            $q->where('name', 'Lim & Fog');
            $q->where('type', 'material');
        })->orWhere(function (Builder $q) {
            $q->where('name', 'Byggmaskiner');
            $q->where('type', 'tool');
        })->get();
    }
}
