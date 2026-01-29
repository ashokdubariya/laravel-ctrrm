<?php

namespace App\Mail;

use App\Models\Alert;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CriticalAlertMail extends Mailable
{
    use Queueable, SerializesModels;

    public Alert $alert;

    public function __construct(Alert $alert)
    {
        $this->alert = $alert;
    }

    public function build()
    {
        return $this->subject('Critical Alert: ' . $this->alert->title)
                    ->view('emails.critical-alert');
    }
}
