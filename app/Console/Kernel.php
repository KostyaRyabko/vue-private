<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Illuminate\Support\Facades\Log;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        //
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        $schedule->command('bel:sync-categories')->daily()->then(function() {
            $this->call('bel:sync-relation-attributes');
            $this->call('bel:sync-inventory-parameters');
            $this->call('bel:sync-products');
            $this->call('generate_category:slug');
            $this->call('generate_product:slug');
            $this->call('generate:sitemap');
            $this->call('bel:sync-relation-products');
        })->withoutOverlapping()->runInBackground();

        // Sellers Stats
        $schedule->command('sync:seller_stats')->everyFiveMinutes()->withoutOverlapping();

        // Stock Stats
        $schedule->command('sync:unit_info')->everyFifteenMinutes()->withoutOverlapping();
        $schedule->command('sync:monitoring_orders_stats')->everyFiveMinutes()->withoutOverlapping();
        $schedule->command('sync:cleaned_info')->everyThirtyMinutes();

        $schedule->command('sync:update_delivered_orders_stats')->everyMinute()->withoutOverlapping();

        $schedule->command('sync:add_customer_and_object_info_by_orders')->everyTenMinutes()->withoutOverlapping();

        $schedule->command('check:sellers_count')->everyFifteenMinutes();

        //crm
        $schedule->command('crm:sync-discounts')->daily()->runInBackground();
        $schedule->command('crm:sync-customer')->everyFiveMinutes();
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
