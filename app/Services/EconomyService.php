<?php
namespace App\Services;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Services\ApiService;

class EconomyService {
    private $apiService;


    public function __construct(ApiService $apiService)
    {
        $this->apiService = $apiService;
    }

    public function maybeGetFilteredListing(array $params = []) {
        $data = $this->apiService->maybeGetFilteredListing(session('token'), $params);

        foreach ($data->invoices as $invoice) {
            //if status obetalt and it was everdue we set it status fortfallen
            if ($invoice->status === 1 && $invoice->due_date < Carbon::now()->format('Y-m-d')) {
                $invoice->status = 5;
            }
        }

        return $data;
    }

    public function getStatusesMapper()
    {
        return [
            1 => [
                'name' => 'unpaid',
                'slug' => 'unpaid'
            ],
            2 => [
                'name' => 'paid',
                'slug' => 'paid'
            ],
            3 => [
                'name' => 'cancelled',
                'slug' => 'cancelled'
            ],
            4 => [
                'name' => 'partpaid',
                'slug' => 'partpaid'
            ],
            5 => [
                'name' => 'overdue',
                'slug' => 'overdue'
            ]
        ];
    }

    public function getTypesMapper()
    {
        return [
            0 => 'debet',
            1 => 'credit',
            2 => 'bonus',
        ];
    }
}
