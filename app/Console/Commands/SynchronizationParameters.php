<?php

namespace App\Console\Commands;

use App\Services\DataSynchronizationService;
use Illuminate\Console\Command;

class SynchronizationParameters extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bel:sync-inventory-parameters';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Synchronization parameters';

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
        \Log::info('start bel:sync-inventory-parameters ' . date('Y-m-d H:i:s'));
        $this->output->writeln('Start syncing parameters.');
        $dataSynchronizationService->synchronizationParameters();
        $this->output->writeln('Done parameters synchronized.');
        \Log::info('end bel:sync-inventory-parameters ' . date('Y-m-d H:i:s'));
        return 0;
    }
}
