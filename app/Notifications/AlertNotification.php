<?php

namespace App\Notifications;

use App\Models\Alert;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AlertNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * The alert instance.
     *
     * @var \App\Models\Alert
     */
    public $alert;

    /**
     * Create a new notification instance.
     */
    public function __construct(Alert $alert)
    {
        $this->alert = $alert;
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
        $subject = $this->getSubjectBySeverity();
        $method = $this->getMethodBySeverity();

        return (new MailMessage)
            ->$method()
            ->subject($subject)
            ->greeting("Hello {$notifiable->name}!")
            ->line($this->alert->message)
            ->line("Client: {$this->alert->client->name}")
            ->line("Alert Type: " . str_replace('_', ' ', ucwords($this->alert->alert_type)))
            ->line("Severity: " . ucfirst($this->alert->severity))
            ->when($this->alert->metadata, function ($mail) {
                return $mail->line("Additional Details: " . json_encode($this->alert->metadata, JSON_PRETTY_PRINT));
            })
            ->action('View Alert', url("/alerts/{$this->alert->id}"))
            ->line('Please review and take appropriate action.');
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray($notifiable): array
    {
        return [
            'alert_id' => $this->alert->id,
            'client_id' => $this->alert->client_id,
            'client_name' => $this->alert->client->name,
            'alert_type' => $this->alert->alert_type,
            'severity' => $this->alert->severity,
            'message' => $this->alert->message,
            'metadata' => $this->alert->metadata,
            'type' => 'alert_triggered',
        ];
    }

    /**
     * Get email subject based on severity.
     */
    private function getSubjectBySeverity(): string
    {
        return match ($this->alert->severity) {
            'critical' => "CRITICAL ALERT: {$this->alert->client->name}",
            'warning' => "Warning Alert: {$this->alert->client->name}",
            'info' => "Info: {$this->alert->client->name}",
            default => "Alert: {$this->alert->client->name}",
        };
    }

    /**
     * Get mail method based on severity.
     */
    private function getMethodBySeverity(): string
    {
        return match ($this->alert->severity) {
            'critical' => 'error',
            'warning' => 'warning',
            default => 'line',
        };
    }
}
