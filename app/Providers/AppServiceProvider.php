<?php

namespace App\Providers;

use App\Policies\Pasien\ServiceRequestPolicy as PasienServiceRequestPolicy;
use App\Policies\Pasien\VisitPolicy as PasienVisitPolicy;
use App\Policies\Petugas\ServiceRequestPolicy as PetugasServiceRequestPolicy;
use App\Policies\Petugas\VisitPolicy as PetugasVisitPolicy;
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
        Gate::define('petugas.visit.viewAny', [PetugasVisitPolicy::class, 'viewAny']);
        Gate::define('petugas.visit.view', [PetugasVisitPolicy::class, 'view']);
        Gate::define('petugas.visit.manageQueue', [PetugasVisitPolicy::class, 'manageQueue']);
        Gate::define('petugas.visit.complete', [PetugasVisitPolicy::class, 'complete']);
        Gate::define('petugas.visit.message', [PetugasVisitPolicy::class, 'sendMessage']);
        Gate::define('petugas.service-request.access', [PetugasServiceRequestPolicy::class, 'access']);
        Gate::define('petugas.service-request.transition', [PetugasServiceRequestPolicy::class, 'transition']);

        Gate::define('pasien.visit.viewAny', [PasienVisitPolicy::class, 'viewAny']);
        Gate::define('pasien.visit.view', [PasienVisitPolicy::class, 'view']);
        Gate::define('pasien.visit.message', [PasienVisitPolicy::class, 'sendMessage']);
        Gate::define('pasien.service-request.create', [PasienServiceRequestPolicy::class, 'create']);
        Gate::define('pasien.service-request.update', [PasienServiceRequestPolicy::class, 'update']);
        Gate::define('pasien.service-request.cancel', [PasienServiceRequestPolicy::class, 'cancel']);
    }
}
