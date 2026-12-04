<?php
namespace App\Mail;

use App\Models\EventInvitation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EventInvitationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public EventInvitation $invitation) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: "Invitación al evento: {$this->invitation->event->name}");
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.event-invitation',
            with: [
                'invitation'  => $this->invitation,
                'event'       => $this->invitation->event,
                'message'     => $this->invitation->message,
                'acceptUrl'   => url("/invitations/{$this->invitation->code}"),
            ],
        );
    }
}