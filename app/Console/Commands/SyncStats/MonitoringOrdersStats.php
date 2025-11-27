<?php

namespace App\Console\Commands\SyncStats;

use App\Services\SynchronizationStatisticsService;
use Illuminate\Console\Command;

class MonitoringOrdersStats extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sync:monitoring_orders_stats';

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
        \Log::info('start sync:monitoring_orders_stats ' . date('Y-m-d H:i:s'));
        $this->service->syncOrdersStats();
        \Log::info('end sync:monitoring_orders_stats ' . date('Y-m-d H:i:s'));
        return 0;
    }
}
