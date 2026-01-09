<?php

namespace App\Providers;

// use Illuminate\Support\Facades\Gate; // Décommentez si vous utilisez les Gates
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy', // Exemple : décommenter et ajuster si vous avez des politiques
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        // Initialisation des politiques ou Gates ici si nécessaire
        // $this->registerPolicies(); // Décommentez si vous utilisez des politiques
    }
}