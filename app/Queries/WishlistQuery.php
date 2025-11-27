<?php

namespace App\Queries;

use App\Models\Wishlist;
use App\Models\WishlistCategory;
use App\Queries\DTO\WishlistSearchDto;
use Illuminate\Database\Eloquent\Builder;

class WishlistQuery
{
    public function getWishlistCategorySearchQuery(WishlistSearchDto $dto): Builder
    {
        $query = WishlistCategory::query();

        if (!$dto->isAll() && !$dto->getContactPrimaryId()) {
            $query->where('user_id', Wishlist::getCurrentUserId());
            $query->where('user_type', Wishlist::getCurrentUserType());
        }

        if ($dto->getContactPrimaryId()) {
            $query
                ->where(function (Builder $query) use ($dto) {
                    $query
                        ->whereHas('contacts', function (Builder $query) use ($dto) {
                            $query->where('primary_id', $dto->getContactPrimaryId());
                        })
                        ->where('user_id', Wishlist::getCurrentUserId())
                        ->where('user_type', Wishlist::getCurrentUserType());

                    if ($dto->isAll()) {
                        $query->orWhere('user_id', "u-{$dto->getContactPrimaryId()}");
                    }
                });
        } elseif ($dto->getCompanyId()) {
            $query->whereHas('companies', function (Builder $query) use ($dto) {
                $query->where('crm_companies.id', $dto->getCompanyId());
            });
        } elseif ($dto->isAll()) {
            $query->where(function (Builder $query) {
                $query->whereHas('companies')
                    ->orWhereHas('contacts');
            });
        }

        return $query;
    }
}
