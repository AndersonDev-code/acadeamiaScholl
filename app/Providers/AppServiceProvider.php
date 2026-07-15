<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;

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

    Gate::before(function (User $user, string $ability) {
        return $user->peutFaire($ability) ? true : null;
    });
        //
        view()->share('niveaux', \App\Models\Niveau::with('specialite')->get());
        view()->share('specialites', \App\Models\Specialite::all());
    }
}
