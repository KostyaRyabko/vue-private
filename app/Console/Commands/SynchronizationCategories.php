<?php

namespace App\Console\Commands;

use App\Services\DataSynchronizationService;
use Illuminate\Console\Command;

class SynchronizationCategories extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bel:sync-categories';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Synchronization categories';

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
        \Log::info('start bel:sync-categories ' . date('Y-m-d H:i:s'));
        $this->output->writeln('Start syncing categories.');
        $res = $dataSynchronizationService->categorySynchronization();
        $res
            ? \Log::info('finish bel:sync-categories ' . date('Y-m-d H:i:s'))
            : \Log::info('error bel:sync-categories ' . date('Y-m-d H:i:s'));
        $res
            ? $this->output->writeln('Done categories synchronized.')
            : $this->output->writeln('Error categories synchronized.');
        return 0;
    }
}
