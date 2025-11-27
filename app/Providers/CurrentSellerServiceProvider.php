<?php

namespace App\Providers;

use App\Helpers\CurrentSeller;
use Illuminate\Support\ServiceProvider;

class CurrentSellerServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind('currentSeller',function(){
            return new CurrentSeller();
        });
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
