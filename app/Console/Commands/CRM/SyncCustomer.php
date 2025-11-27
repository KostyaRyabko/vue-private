<?php

namespace App\Console\Commands\CRM;

use App\Services\CRM\SyncCustomerService;
use Illuminate\Console\Command;

class SyncCustomer extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'crm:sync-customer';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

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
     * @param SyncCustomerService $syncCustomerService
     * @return int
     */
    public function handle(SyncCustomerService $syncCustomerService)
    {
        \Log::info('start crm:sync-customer ' . date('Y-m-d H:i:s'));
        $syncCustomerService->sync();
        \Log::info('end crm:sync-customer ' . date('Y-m-d H:i:s'));
        return 0;
    }
}
