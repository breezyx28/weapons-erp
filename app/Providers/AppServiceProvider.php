<?php

namespace App\Providers;

use App\Models\Expense;
use App\Models\Invoice;
use App\Models\User;
use App\Models\Weapon;
use App\Models\WeaponCertificate;
use App\Observers\ExpenseObserver;
use App\Observers\InvoiceObserver;
use App\Observers\UserObserver;
use App\Observers\WeaponCertificateObserver;
use App\Observers\WeaponObserver;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Vite::prefetch(concurrency: 3);

        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        Weapon::observe(WeaponObserver::class);
        WeaponCertificate::observe(WeaponCertificateObserver::class);
        Invoice::observe(InvoiceObserver::class);
        Expense::observe(ExpenseObserver::class);
        User::observe(UserObserver::class);
    }
}
