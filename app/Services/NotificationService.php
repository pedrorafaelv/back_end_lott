<?php
namespace App\Services;

use App\Models\Event;
use App\Models\EventInvitation;
use App\Models\User;

class NotificationService
{
    public function __construct(private MessageService $messages) {}

    public function invitationCreated(EventInvitation $inv): void
    {
        $invitee = $inv->invitee;
        if (!$invitee) return;
        $this->messages->systemToUser(
            $invitee,
            "Fuiste invitado al evento {$inv->event->name}",
            'event_invitation',
            ['event_id' => $inv->event_id, 'invitation_id' => $inv->id, 'code' => $inv->code]
        );
    }

    public function eventExtended(Event $event): void
    {
        foreach ($event->invitations()->with('invitee')->get() as $inv) {
            if ($inv->invitee) {
                $this->messages->systemToUser(
                    $inv->invitee,
                    "El evento {$event->name} fue ampliado hasta {$event->end_date}",
                    'event_announcement',
                    ['event_id' => $event->id]
                );
            }
        }
    }

    public function eventClosed(Event $event): void { /* similar */ }
    public function eventCancelled(Event $event): void { /* similar */ }
}