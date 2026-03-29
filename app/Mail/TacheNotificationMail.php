<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TacheNotificationMail extends Mailable
{
   public string $messageText;

public function __construct(string $messageText)
{
    $this->messageText = $messageText;
}

public function build()
{
    return $this
        ->subject('Notification WorkFlow')
        ->view('emails.notification');
}

}
