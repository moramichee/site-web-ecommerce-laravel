<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use App\Models\Category; // N'oubliez pas d'importer votre modèle Category

class ComposerServiceProvider extends ServiceProvider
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
        // Partage la variable 'categories' avec la vue 'layouts.app'
        // Cela rendra $categories disponible dans votre fichier resources/views/layouts/app.blade.php
        View::composer('layouts.app', function ($view) {
            $view->with('categories', Category::all());
        });
    }
}