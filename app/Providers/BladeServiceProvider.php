<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use App\Helpers\NumberHelper;

class BladeServiceProvider extends ServiceProvider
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
    public function boot()
    {
        Blade::if('hasToken', function () {
            return session()->has('token');
        });
        Blade::directive('money', function ($expression) {
            $class = self::class;
            return "<?php echo $class::render($expression) ?>";
        });
    }

    /**
     * @param $amount
     * @param int $decimals
     * @param string $dec_point
     * @return string
     */
    public static function render($amount, $decimals = 2, $dec_point = ',') {
        return NumberHelper::moneyFormat($amount, $decimals, $dec_point);
    }
}
