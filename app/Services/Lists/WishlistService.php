<?php

namespace App\Services\Lists;

use App\Models\CRM\Contact;
use App\Models\User;
use App\Models\Wishlist;
use App\Models\WishlistCategory;
use App\Services\Traits\ListBaseParams;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class WishlistService
{
    use ListBaseParams;

    private function getDefaultSort(): string
    {
        return 'name';
    }

    protected function getDefaultOrder(): string
    {
        return 'asc';
    }

    private function getSortFields(): array
    {
        return [
            'id' => 'id',
            'name' => 'name',
        ];
    }

    /**
     * @param array $params
     *
     * @return LengthAwarePaginator|Collection
     */
    public function list(array $params = [])
    {
        $params = $this->validateListParams($params);

        $search = $params['search'] ?? null;
        $createdBy = $params['created_by'] ?? [];
        $createdByType = $params['created_by_type'] ?? [];
        $statuses = $params['statuses'] ?? [];
        $status = $params['status'] ?? false;
        $archive = WishlistCategory::UNARCHIVED;

        $tableName = (new WishlistCategory())->getTable();
        $query = WishlistCategory::query()
            //filter by archive
            ->where("{$tableName}.archived", $archive)
            //list name filter
            ->when($search, function ($query) use ($search, $tableName) {
                $query->where($tableName . '.name', 'like', '%' . $search . '%');
            })
            //created_by filter
            ->when($createdBy, function ($query) use ($createdBy, $tableName) {
                $query->whereIn("{$tableName}.user_id", $createdBy);
            })
            //created_by_type filter
            ->when($createdByType, function ($query) use ($createdByType, $tableName) {
                $query->whereIn("{$tableName}.user_type", $createdByType);
            })
            //status filter
            ->when($statuses, function ($query) use ($statuses, $tableName) {
                $query->whereIn("{$tableName}.published", $statuses);
            })
            ->when($status !== false, function ($query) use ($status, $tableName) {
                $query->where("{$tableName}.published", $status);
            })
            ->select(\DB::raw("{$tableName}.*,
                (SELECT 1 FROM `wishlists`
                    INNER JOIN `products` ON `wishlists`.`product_primary_id` = `products`.`primary_id`
                    WHERE `wishlists`.`wishlist_id` = {$tableName}.id LIMIT 1) hasProducts"))
            ->orderBy($params['sort'], $params['order'])
        ;

        $query = $this->addFilterByCurrentUserType($query);

        return $this->getResult($query, $params['limit']);
    }

    /**
     * @param array $params
     *
     * @return LengthAwarePaginator|Collection
     */
    public function listArchived(array $params = [])
    {
        $params = $this->validateListParams($params);

        $search = $params['search'] ?? null;
        $createdBy = $params['created_by'] ?? [];
        $archive = WishlistCategory::ARCHIVED;

        $tableName = (new WishlistCategory())->getTable();
        $currentUserType = Wishlist::getCurrentUserType();
        $query = WishlistCategory::query()
            //filter by archive
            ->where("{$tableName}.archived", $archive)
            ->where('user_type', $currentUserType)
            //list name filter
            ->when($search, function ($query) use ($search, $tableName) {
                $query->where($tableName . '.name', 'like', '%' . $search . '%');
            })
            //created_by filter
            ->when($createdBy, function ($query) use ($createdBy, $tableName) {
                $query->whereIn("{$tableName}.user_id", $createdBy);
            })
            ->orderBy($params['sort'], $params['order'])
        ;

        // show only lists archived by current user
        if ($currentUserType === Wishlist::USER_TYPE_USER) {
            $query = $query->where('user_id', Wishlist::getCurrentUserId());
        }

        return $this->getResult($query, $params['limit']);
    }

    /**
     * @param array $params
     *
     * @return LengthAwarePaginator|Collection
     */
    public function sharedList(array $params = [])
    {
        $params = $this->validateListParams($params);

        $search = $params['search'] ?? null;
        $createdBy = $params['created_by'] ?? [];
        $companyId = session()->get('user')->customer_id;

        $tableName = (new WishlistCategory())->getTable();
        $query = WishlistCategory::query()
            ->where(function(Builder $q) use ($companyId) {
                $q->whereHas('contacts', function (Builder $q) use ($companyId) {
                    $q->where('crm_contacts.store_admin', Contact::ADMIN_ACCOUNT);
                    $q->join('crm_customers', 'crm_customers.company_id', '=', 'crm_contacts.company_id');
                    $q->where('crm_customers.primary_id', $companyId);
                })
                ->orWhereHas('companies', function (Builder $query) use ($companyId) {
                    $query->join('crm_customers', 'crm_customers.company_id', '=', 'crm_companies.id');
                    $query->where('crm_customers.primary_id', $companyId);
                });
            })
            //list name filter
            ->when($search, function ($query) use ($search, $tableName) {
                $query->where($tableName . '.name', 'like', '%' . $search . '%');
            })
            //filter by archive
            ->where("{$tableName}.archived",  WishlistCategory::UNARCHIVED)
            //created_by filter
            ->when($createdBy, function ($query) use ($createdBy, $tableName) {
                $query->whereIn("{$tableName}.user_id", $createdBy);
            })
            ->orderBy($params['sort'], $params['order'])
        ;

        return $this->getResult($query, $params['limit']);
    }

    /**
     * @return array
     */
    public function getUsersWithIdKeys(): array
    {
        $users = User::query()
            ->join('wishlist_category', 'users.primary_id', '=', 'wishlist_category.user_id')
            ->where('wishlist_category.user_type', Wishlist::USER_TYPE_SELLER)
            ->select('users.*')
            ->distinct()
            ->orderBy('users.name')
            ->get();

        $usersIdKeys = [];
        $sellerCompanyText = '';
        if (Wishlist::getCurrentUserType() === Wishlist::USER_TYPE_USER) {
            $currentUser = session('user');
            $usersIdKeys[] = [
                'user_id' => Wishlist::getCurrentUserId(),
                'label' => $currentUser->name,
            ];

            $sellerCompanyText = ', COT Sverige AB';
        }

        foreach ($users as $user) {
            $usersIdKeys[] = ['user_id' => $user->primary_id, 'label' => $user->name . $sellerCompanyText];
        }

        return $usersIdKeys;
    }

    /**
     * @return array
     */
    public function getUsersWithIdKeysAndMe(): array
    {
        $users = $this->getUsersWithIdKeys();
        $currentUserId = Wishlist::getCurrentUserId();
        $key = array_search($currentUserId, array_column($users, 'user_id'), true);
        if ($key !== false) {
            unset($users[$key]);
        }
        array_unshift($users, ['user_id' => $currentUserId, 'label' => __('wishlist.created_by_me')]);

        return $users;
    }

    /**
     * @param Builder $query
     * @return Builder
     */
    private function addFilterByCurrentUserType(Builder $query): Builder
    {
        $currentUserType = Wishlist::getCurrentUserType();
        if ($currentUserType === Wishlist::USER_TYPE_SELLER) {
            $query = $query->where('user_type', $currentUserType);
        } else {
            $query = $query->where(function ($query) use ($currentUserType) {
                $query->where(function ($query) use ($currentUserType) {
                    $query->where('user_type', $currentUserType)
                        ->where('user_id', Wishlist::getCurrentUserId());
                });
                $query->orWhere(function ($query) {
                    $query->where("published", WishlistCategory::PUBLISHED);
                    $query->where(function ($query) {
                        $query->whereHas('contacts', function ($q) {
                            $q->where('user_wishlist_categories.userable_id', Wishlist::getCurrentUserId());
                        });
                        $query->orWhereHas('companies', function ($q) {
                            $q->where('user_wishlist_categories.userable_id', Wishlist::getCurrentUserId());
                        });
                        $query->orWhereHas('companies', function (Builder $query) {
                            $query->join('crm_customers', 'crm_customers.company_id', '=', 'crm_companies.id');
                            $query->where('crm_customers.primary_id', session()->get('user')->customer_id);
                        });
                    });
                });
            });
        }

        return $query;
    }
}
