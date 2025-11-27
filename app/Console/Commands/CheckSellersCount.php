<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Services\ApiService;
use App\Services\CRM\SyncCustomerService;
use App\Services\DataSynchronizationService;
use App\Services\SyncSellerService;
use Artisan;
use Illuminate\Console\Command;

class CheckSellersCount extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'check:sellers_count';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * @param SyncCustomerService $syncCustomerService
     * @return int
     */
    public function handle(ApiService $apiService)
    {
        \Log::info('start check:sellers_count ' . date('Y-m-d H:i:s'));
        $apiUsersCount = $apiService->getSellersCount();
        $localUsersCount = User::count();
        Artisan::call('sync:sellers');
        \Log::info('end check:sellers_count ' . date('Y-m-d H:i:s'));
        return 0;
    }
}
