<?php

namespace App\Providers;

use App\Events\AlertTriggered;
use App\Events\ClientCreated;
use App\Events\ClientInactive;
use App\Events\ClientStatusChanged;
use App\Events\CommitmentMissed;
use App\Events\HealthScoreCalculated;
use App\Events\HealthScoreDropped;
use App\Listeners\CreateHealthScoreAlert;
use App\Listeners\CreateInactivityAlert;
use App\Listeners\CreateMissedCommitmentAlert;
use App\Listeners\CreateTimelineEvent;
use App\Listeners\LogAuditEvent;
use App\Listeners\RecalculateHealthScore;
use App\Listeners\SendAlertEmail;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],

        // Client Events
        ClientCreated::class => [
            CreateTimelineEvent::class,
            RecalculateHealthScore::class,
            LogAuditEvent::class,
        ],

        ClientStatusChanged::class => [
            CreateTimelineEvent::class,
            RecalculateHealthScore::class,
            LogAuditEvent::class,
        ],

        // Commitment Events
        CommitmentMissed::class => [
            CreateTimelineEvent::class,
            RecalculateHealthScore::class,
            LogAuditEvent::class,
            CreateMissedCommitmentAlert::class,
        ],

        // Health Score Events
        HealthScoreCalculated::class => [
            CreateHealthScoreAlert::class,
        ],
        
        HealthScoreDropped::class => [
            CreateTimelineEvent::class,
            LogAuditEvent::class,
        ],
        
        // Inactivity Events
        ClientInactive::class => [
            CreateInactivityAlert::class,
        ],

        // Alert Events
        AlertTriggered::class => [
            CreateTimelineEvent::class,
            SendAlertEmail::class,
            LogAuditEvent::class,
        ],
    ];

    /**
     * Register any events for your application.
     */
    public function boot(): void
    {
        //
    }

    /**
     * Determine if events and listeners should be automatically discovered.
     */
    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}
