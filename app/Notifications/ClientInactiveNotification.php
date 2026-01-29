<?php

namespace App\Notifications;

use App\Models\Client;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ClientInactiveNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * The client instance.
     *
     * @var \App\Models\Client
     */
    public $client;

    /**
     * Number of days inactive.
     *
     * @var int
     */
    public $daysInactive;

    /**
     * Create a new notification instance.
     */
    public function __construct(Client $client, int $daysInactive)
    {
        $this->client = $client;
        $this->daysInactive = $daysInactive;
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via($notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("Inactive Client Alert: {$this->client->name}")
            ->greeting("Hello {$notifiable->name}!")
            ->line("Client {$this->client->name} has been inactive for {$this->daysInactive} days.")
            ->line("Last Interaction: {$this->client->last_interaction_at?->diffForHumans() ?? 'Never'}")
            ->line("Current Health Score: {$this->client->health_score}")
            ->action('View Client', url("/clients/{$this->client->id}"))
            ->line('Suggested Actions:')
            ->line('Send a check-in email or call the client')
            ->line('Review if there are any unresolved issues')
            ->line('Schedule a follow-up meeting')
            ->line('Log an interaction after reaching out');
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray($notifiable): array
    {
        return [
            'client_id' => $this->client->id,
            'client_name' => $this->client->name,
            'days_inactive' => $this->daysInactive,
            'last_interaction_at' => $this->client->last_interaction_at?->toISOString(),
            'type' => 'client_inactive',
            'severity' => 'warning',
        ];
    }
}
