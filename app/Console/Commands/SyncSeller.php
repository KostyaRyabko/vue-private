<?php

namespace App\Console\Commands;

use App\Services\CRM\SyncCustomerService;
use App\Services\DataSynchronizationService;
use App\Services\SyncSellerService;
use Illuminate\Console\Command;

class SyncSeller extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sync:sellers';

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
    public function handle(SyncSellerService $service)
    {
        \Log::info('start sync:sellers ' . date('Y-m-d H:i:s'));
        $service->syncSeller();
        \Log::info('end sync:sellers ' . date('Y-m-d H:i:s'));
        return 0;
    }
}
