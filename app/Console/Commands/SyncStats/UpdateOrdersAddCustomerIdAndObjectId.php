<?php

namespace App\Console\Commands\SyncStats;

use App\Services\SynchronizationStatisticsService;
use Illuminate\Console\Command;

class UpdateOrdersAddCustomerIdAndObjectId extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sync:add_customer_and_object_info_by_orders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Monitoring of unsent orders and new orders for today';

    /**
     * @var SynchronizationStatisticsService
     */
    private $service;

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct(SynchronizationStatisticsService $service)
    {
        parent::__construct();
        $this->service = $service;
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        \Log::info('start sync:add_customer_and_object_info_by_orders ' . date('Y-m-d H:i:s'));
        $this->service->updateOrders();
        \Log::info('end sync:add_customer_and_object_info_by_orders ' . date('Y-m-d H:i:s'));
        return 0;
    }
}
