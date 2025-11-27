<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot(): void
    {
        View::composer(
            'components.header',
            'App\Http\View\Composers\HeaderComposer'
        );
        View::composer(
            'components.navbar',
            'App\Http\View\Composers\NavBarComposer'
        );
        View::composer(
            'components.breadcrumbs',
            'App\Http\View\Composers\BreadcrumbsComposer'
        );
        View::composer(
            'components.sorting-products',
            'App\Http\View\Composers\SortingProductsComposer'
        );
    }
}
