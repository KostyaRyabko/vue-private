<?php

namespace App\Console\Commands\SyncStats;

use App\Services\SynchronizationStatisticsService;
use Illuminate\Console\Command;

class UnitInfo extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sync:unit_info';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Updates amount tools in rent';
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
        \Log::info('start sync:unit_info ' . date('Y-m-d H:i:s'));
        $this->service->unitInfo();
        \Log::info('end sync:unit_info ' . date('Y-m-d H:i:s'));
        return 0;
    }
}
