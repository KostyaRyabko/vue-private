<?php
declare(strict_types=1);

namespace App\Console\Commands;

use App\Services\DataSynchronizationService;
use Illuminate\Console\Command;

/**
 *
 */
class SynchronizationRelationProducts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bel:sync-relation-products';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Synchronization relation products';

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
        \Log::info('start bel:sync-relation-products ' . date('Y-m-d H:i:s'));
        $this->output->writeln('Start syncing relation products.');
        $dataSynchronizationService->synchronizationRelationProducts();
        $this->output->writeln('Done relation products synchronized.');
        \Log::info('end bel:sync-relation-products ' . date('Y-m-d H:i:s'));
        return 0;
    }
}
