<?php

namespace App\Console\Commands;

use App\Services\ShopAttributesService;
use Illuminate\Console\Command;

class SyncRelationAttributes extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bel:sync-relation-attributes';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Synchronization attributes';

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
     * @param ShopAttributesService $shopAttributesService
     * @return int
     */
    public function handle(ShopAttributesService $shopAttributesService)
    {
        \Log::info('start bel:sync-relation-attributes ' . date('Y-m-d H:i:s'));
        $this->output->writeln('Start syncing attributes.');
        $shopAttributesService->syncAttributes();
        $this->output->writeln('Done attributes synchronized.');
        \Log::info('end bel:sync-relation-attributes ' . date('Y-m-d H:i:s'));
        return 0;
    }
}
