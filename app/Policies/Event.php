<?php
namespace App\Policies;

use App\Models\Event;
use App\Models\User;

class EventPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        if ($user->is_admin) return true;     // admin global siempre pasa
        return null;
    }

    public function view(User $user, Event $event): bool
    {
        if ((int)$event->privacy === 0) return true;
        if ($event->user_id === $user->id) return true;
        return $event->invitations()
            ->where('invitee_id', $user->id)
            ->whereIn('status', ['pending','accepted'])
            ->exists();
    }

    public function create(User $user): bool
    {
        $current = $user->levelUserCurrent;
        return $current && $current->level && $current->level->can_create_events;
    }

    public function update(User $user, Event $event): bool
    {
        return $event->user_id === $user->id;
    }

    public function manage(User $user, Event $event): bool   { return $this->update($user, $event); }
    public function close(User $user, Event $event): bool    { return $this->update($user, $event); }
    public function cancel(User $user, Event $event): bool   { return $this->update($user, $event); }
}