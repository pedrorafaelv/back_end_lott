<?php
namespace App\Mail;

use App\Models\Event;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EventCancelledMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Event $event, public User $recipient) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: "Evento cancelado: {$this->event->name}");
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.event-cancelled',
            with: ['event' => $this->event, 'recipient' => $this->recipient],
        );
    }
}