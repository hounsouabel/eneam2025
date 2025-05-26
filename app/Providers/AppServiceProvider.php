<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Classe;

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
    $this->loadMigrationsFrom([
        database_path('migrations'),
        database_path('migrations/gestion_memoires'),
        database_path('migrations/gestion_contrats'),
        database_path('migrations/gestion_resultats'),
        database_path('migrations/GestionReclamations'),
        database_path('migrations/suivi_presence'),
        database_path('migrations/evaluation_enseignements'),
    ]);

    // Add your View composer logic here
    \View::composer('layouts.master', function ($view) {
        $view->with('classesMenu', \App\Models\Classe::orderBy('nom')->get());
    });
}
}
