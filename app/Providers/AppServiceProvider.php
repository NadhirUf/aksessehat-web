<?php

namespace App\Providers;

use App\Policies\Pasien\ServiceRequestPolicy as PasienServiceRequestPolicy;
use App\Policies\Pasien\VisitPolicy as PasienVisitPolicy;
use Illuminate\Support\Facades\Gate;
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

        Gate::define('pasien.visit.viewAny', [PasienVisitPolicy::class, 'viewAny']);
        Gate::define('pasien.visit.view', [PasienVisitPolicy::class, 'view']);
        Gate::define('pasien.visit.message', [PasienVisitPolicy::class, 'sendMessage']);
        Gate::define('pasien.service-request.create', [PasienServiceRequestPolicy::class, 'create']);
        Gate::define('pasien.service-request.update', [PasienServiceRequestPolicy::class, 'update']);
        Gate::define('pasien.service-request.cancel', [PasienServiceRequestPolicy::class, 'cancel']);
    }
}
