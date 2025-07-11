<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Routing\UrlGenerator;
use Illuminate\Support\Facades\View;
use App\Models\Classe;
use App\Models\Cahier;
use App\Observers\CahierObserver;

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
    public function boot(UrlGenerator $url): void
    {
        $this->loadMigrationsFrom([
            database_path('migrations'),
            database_path('migrations/evaluation_enseignements'),
            database_path('migrations/gestion_memoires'),
            database_path('migrations/gestion_reclamations'),
            database_path('migrations/suivi_presence'),
        ]);

        // Add your View composer logic here
        \View::composer('*', function ($view) {
            $view->with('classesMenu', \App\Models\Classe::orderBy('nom')->get());
        });
         Cahier::observe(CahierObserver::class);

         if (env('APP_ENV') == 'production') {
            $url->forceScheme('https');
        }
    }
}
