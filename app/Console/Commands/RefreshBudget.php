<?php

namespace App\Console\Commands;

use App\Models\CRM\Contact;
use App\Services\CRM\SyncCustomerService;
use App\Services\DataSynchronizationService;
use App\Services\SyncSellerService;
use Illuminate\Console\Command;

class RefreshBudget extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sync:refresh-budget';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Refreshes budget to nominal';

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
    public function handle(SyncSellerService $service)
    {
        $list = Contact::whereNotNull('nominal_budget')->get();
        foreach ($list as $contact) {
            $contact->update(['rest_budget' => $contact->nominal_budget]);
        }
        return 0;
    }
}
