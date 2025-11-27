<?php

declare(strict_types=1);

namespace App\Services\Core;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;

class PaginationService
{
    public const DEFAULT_PER_PAGE = 10;


    /**
     * @param       $items
     * @param array $parameters
     *
     * @return LengthAwarePaginator
     */
    public function paginate($items, array $parameters)
    {
        $perPage = $parameters['per_page'] ?? self::DEFAULT_PER_PAGE;
        $options = $parameters['options'] ?? [];
        $page = Paginator::resolveCurrentPage() ?: 1;
        $items = $items instanceof Collection ? $items : Collection::make($items);

        return new LengthAwarePaginator($items->forPage($page, $perPage)->values(), $items->count(), $perPage, $page, $options);
    }

    /**
     * @param array $parameters
     * @param int   $totalCount
     * @param array $data
     *
     * @return array
     */
    public function getCustomPaginationFromParameters(array $parameters, int $totalCount, array $data): array
    {
        $pagination = [
            'current_page' => (int)($parameters['page'] ?? 1),
            'per_page' => (int)($parameters['per_page'] ?? 10),
            'total' => $totalCount,
        ];
        $lastPage = $pagination['total'] % $pagination['per_page']
            ? ($pagination['total'] / $pagination['per_page']) + 1
            : $pagination['total'] / $pagination['per_page'];
        $pagination['last_page'] = (int)$lastPage;

        $pagination['data'] = $data;

        return $pagination;
    }
}
