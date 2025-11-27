<?php

namespace App\Console\Commands\SyncStats;

use App\Services\SynchronizationStatisticsService;
use Carbon\Carbon;
use Illuminate\Console\Command;

class OrderFormDateAndNotDelivered extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sync:order_from_date_and_not_delivered {startDate? : optional parameter in format (Y-m-d) }';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update orders data from the specified date,
    startDate - optional parameter in format (Y-m-d)';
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
        \Log::info('start sync:order_from_date_and_not_delivered ' . date('Y-m-d H:i:s'));
        if ($this->argument('startDate')) {
            $date = Carbon::parse($this->argument('startDate'));
        } else {
            $date = now();
        }
        $this->service->ordersFromDateAndNotDelivered($date);
        \Log::info('end sync:order_from_date_and_not_delivered ' . date('Y-m-d H:i:s'));
        return 0;
    }
}
