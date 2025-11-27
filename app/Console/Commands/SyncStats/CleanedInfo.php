<?php

namespace App\Console\Commands\SyncStats;

use App\Services\SynchronizationStatisticsService;
use Illuminate\Console\Command;

class CleanedInfo extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sync:cleaned_info';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Updates the time spent for cleaning tools';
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
        \Log::info('start sync:cleaned_info ' . date('Y-m-d H:i:s'));
        $this->service->cleanedInfo();
        \Log::info('end sync:cleaned_info ' . date('Y-m-d H:i:s'));
        return 0;
    }
}
