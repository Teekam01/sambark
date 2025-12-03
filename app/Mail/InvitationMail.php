<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InvitationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $inviteLink;
    public $companyName;
    public $email;
    public $password;


    public function __construct(string $inviteLink, string $companyName, string $email, string $password)
    {
        $this->inviteLink   = $inviteLink;
        $this->companyName  = $companyName;
        $this->email  = $email;
        $this->password  = $password;
    }


    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Invitation to Join ' . $this->companyName,
        );
    }


    public function content(): Content
    {
        return new Content(
            view: 'admin.emails.invitation',
        );
    }


    public function attachments(): array
    {
        return [];
    }
}
