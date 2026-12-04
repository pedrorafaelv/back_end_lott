<?php
namespace App\Services;

use App\Models\Event;
use App\Models\EventInvitation;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class EventInvitationService
{
    public function invite(Event $event, User $inviter, array $inviteeIds, ?string $message, ?string $expiresAt): array
    {
        if (in_array($event->status, ['closed','cancelled'], true)) {
            throw ValidationException::withMessages(['status' => 'El evento no admite invitaciones.']);
        }
        $created = [];
        DB::transaction(function () use ($event, $inviter, $inviteeIds, $message, $expiresAt, &$created) {
            foreach ($inviteeIds as $id) {
                if ((int)$id === $inviter->id) continue;
                $inv = EventInvitation::firstOrCreate(
                    ['event_id' => $event->id, 'invitee_id' => $id],
                    [
                        'inviter_id' => $inviter->id,
                        'status'     => 'pending',
                        'code'       => Str::random(32),
                        'message'    => $message,
                        'invited_at' => now(),
                        'expires_at' => $expiresAt,
                    ]
                );
                $created[] = $inv;
            }
        });
        return $created;
    }

    public function respond(EventInvitation $inv, User $user, string $action): EventInvitation
    {
        if ($inv->invitee_id !== $user->id) {
            throw ValidationException::withMessages(['invitation' => 'No autorizado.']);
        }
        if ($inv->status !== 'pending') {
            throw ValidationException::withMessages(['invitation' => 'La invitación ya fue respondida.']);
        }
        if ($inv->expires_at && $inv->expires_at->isPast()) {
            $inv->update(['status' => 'expired']);
            throw ValidationException::withMessages(['invitation' => 'La invitación expiró.']);
        }
        $inv->update([
            'status'       => $action === 'accept' ? 'accepted' : 'rejected',
            'responded_at' => now(),
        ]);
        return $inv->refresh();
    }
}