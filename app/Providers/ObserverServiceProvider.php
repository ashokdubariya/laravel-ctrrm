<?php

namespace App\Providers;

use App\Models\Client;
use App\Models\Commitment;
use App\Models\Interaction;
use App\Observers\ClientObserver;
use App\Observers\CommitmentObserver;
use App\Observers\InteractionObserver;
use Illuminate\Support\ServiceProvider;

class ObserverServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        Client::observe(ClientObserver::class);
        Commitment::observe(CommitmentObserver::class);
        Interaction::observe(InteractionObserver::class);
    }
}
