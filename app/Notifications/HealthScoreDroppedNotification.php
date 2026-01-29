<?php

namespace App\Notifications;

use App\Models\Client;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class HealthScoreDroppedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * The client instance.
     *
     * @var \App\Models\Client
     */
    public $client;

    /**
     * The old health score.
     *
     * @var float
     */
    public $oldScore;

    /**
     * The new health score.
     *
     * @var float
     */
    public $newScore;

    /**
     * Create a new notification instance.
     */
    public function __construct(Client $client, float $oldScore, float $newScore)
    {
        $this->client = $client;
        $this->oldScore = $oldScore;
        $this->newScore = $newScore;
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
        $dropAmount = round($this->oldScore - $this->newScore, 1);

        return (new MailMessage)
            ->subject("Health Score Alert: {$this->client->name}")
            ->greeting("Hello {$notifiable->name}!")
            ->warning()
            ->line("The health score for {$this->client->name} has dropped significantly.")
            ->line("Previous Score: {$this->oldScore}")
            ->line("Current Score: {$this->newScore}")
            ->line("Drop: -{$dropAmount} points")
            ->action('View Client Details', url("/clients/{$this->client->id}"))
            ->line('Recommended Actions:')
            ->line('Review recent interactions and commitments')
            ->line('Schedule a check-in call with the client')
            ->line('Address any outstanding issues or concerns')
            ->line('Update commitment deadlines if needed');
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray($notifiable): array
    {
        return [
            'client_id' => $this->client->id,
            'client_name' => $this->client->name,
            'old_score' => $this->oldScore,
            'new_score' => $this->newScore,
            'drop_amount' => $this->oldScore - $this->newScore,
            'type' => 'health_score_dropped',
            'severity' => 'warning',
        ];
    }
}
