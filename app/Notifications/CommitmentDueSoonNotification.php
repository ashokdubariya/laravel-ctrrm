<?php

namespace App\Notifications;

use App\Models\Commitment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CommitmentDueSoonNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * The commitment instance.
     *
     * @var \App\Models\Commitment
     */
    public $commitment;

    /**
     * Create a new notification instance.
     */
    public function __construct(Commitment $commitment)
    {
        $this->commitment = $commitment;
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
        $dueDate = $this->commitment->due_date->format('M d, Y g:i A');
        $clientName = $this->commitment->client->name;

        return (new MailMessage)
            ->subject("⏰ Commitment Due Soon: {$this->commitment->title}")
            ->greeting("Hello {$notifiable->name}!")
            ->line("A commitment is due soon for client **{$clientName}**.")
            ->line("**Commitment:** {$this->commitment->title}")
            ->line("**Due Date:** {$dueDate}")
            ->line("**Description:** {$this->commitment->description}")
            ->action('View Commitment', url("/commitments/{$this->commitment->id}"))
            ->line('Please ensure this commitment is completed on time to maintain client trust.');
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray($notifiable): array
    {
        return [
            'commitment_id' => $this->commitment->id,
            'client_id' => $this->commitment->client_id,
            'client_name' => $this->commitment->client->name,
            'title' => $this->commitment->title,
            'due_date' => $this->commitment->due_date->toISOString(),
            'type' => 'commitment_due_soon',
        ];
    }
}
