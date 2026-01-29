<?php

namespace App\Providers;

use App\Models\Alert;
use App\Models\Client;
use App\Models\Commitment;
use App\Models\Interaction;
use App\Models\TenantSetting;
use App\Policies\AlertPolicy;
use App\Policies\ClientPolicy;
use App\Policies\CommitmentPolicy;
use App\Policies\InteractionPolicy;
use App\Policies\TenantSettingsPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Client::class => ClientPolicy::class,
        Commitment::class => CommitmentPolicy::class,
        Alert::class => AlertPolicy::class,
        Interaction::class => InteractionPolicy::class,
        TenantSetting::class => TenantSettingsPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        //
    }
}
