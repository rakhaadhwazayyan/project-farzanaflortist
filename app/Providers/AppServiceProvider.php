<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();
        Carbon::setLocale('id');

        // Pemakaian di Blade: @rupiah($angka)
        Blade::directive('rupiah', function ($expression) {
            return "<?php echo \\App\\Support\\Util::rupiah({$expression}); ?>";
        });
    }
}
