<?php

namespace App\Http\Controllers\Ajax;

use App\Http\Controllers\Controller;
use App\Services\Core\PaginationService;
use App\Services\StatisticService;
use Illuminate\Http\Request;

class StatisticController extends Controller
{

    /**
     * @var StatisticService
     */
    private $statisticService;
    /**
     * @var PaginationService
     */
    private $pagination;

    public function __construct(StatisticService $statisticService, PaginationService $pagination)
    {
        $this->statisticService = $statisticService;
        $this->pagination = $pagination;
    }

    /**
     * @param Request $request
     *
     * @return array
     */
    public function index(Request $request): array
    {
        $parameters = $request->all();
        $stats = $this->statisticService->getStatistics($parameters);
        $sum = $this->statisticService->sumStatistics($stats);

        return [
            'statistics' => $this->pagination->paginate($stats, $parameters),
            'sum' => $sum,
        ];
    }
}
