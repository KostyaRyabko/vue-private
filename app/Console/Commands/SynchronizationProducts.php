<?php

namespace App\Console\Commands;

use App\Services\DataSynchronizationService;
use Illuminate\Console\Command;

class SynchronizationProducts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bel:sync-products';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Synchronization products';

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
     * @param DataSynchronizationService $dataSynchronizationService
     * @return int
     */
    public function handle(DataSynchronizationService $dataSynchronizationService)
    {
        \Log::info('start bel:sync-products ' . date('Y-m-d H:i:s'));
        $this->output->writeln('Start syncing products.');
        $dataSynchronizationService->synchronizationProducts();
        $this->output->writeln('Done products synchronized.');
        \Log::info('end bel:sync-products ' . date('Y-m-d H:i:s'));
        return 0;
    }
}
