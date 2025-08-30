<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        // Définir les gates (permissions) basées sur les rôles
        Gate::define('veterinaire_principal', function ($user) {
            return $user->role === 'veterinaire_principal';
        });

        Gate::define('collaborateur', function ($user) {
            return $user->role === 'collaborateur';
        });
    }
}