<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class VerificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public readonly string $email) {}

    public function build(): self
    {
        return $this->subject(config('app.name') . ' verification code')
            ->view('emails.verification-code');
    }
}
