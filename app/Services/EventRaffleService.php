<?php
namespace App\Services;

use App\Models\Event;
use App\Models\Raffle;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EventRaffleService
{
    public function link(Event $event, Raffle $raffle, User $actor): void
    {
        if (!in_array($event->status, ['draft','scheduled','active'], true)) {
            throw ValidationException::withMessages(['status' => 'El evento no admite nuevos sorteos.']);
        }
        if ($raffle->isLinkedToEvent()) {
            throw ValidationException::withMessages(['raffle_id' => 'El sorteo ya está vinculado a un evento.']);
        }
        if ($raffle->hasPurchasedCards()) {
            throw ValidationException::withMessages(['raffle_id' => 'El sorteo ya tiene cartones comprados.']);
        }
        if ($raffle->user_id !== $event->user_id && !$actor->is_admin) {
            throw ValidationException::withMessages(['raffle_id' => 'El sorteo no pertenece al anfitrión del evento.']);
        }
        $raffleStart = $raffle->start_date ?? $raffle->scheduled_date;
        if ($raffleStart && $raffleStart < $event->start_date) {
            throw ValidationException::withMessages(['raffle_id' => 'El sorteo inicia antes del evento.']);
        }
        // Solapamiento opción 4: solo start_date iguales
        if ($raffleStart) {
            $exists = $event->raffles()
                ->whereIn('raffles.status', ['draft','scheduled','active','closing'])
                ->where(function ($q) use ($raffleStart) {
                    $q->where('raffles.start_date', $raffleStart)
                      ->orWhere('raffles.scheduled_date', $raffleStart);
                })
                ->exists();
            if ($exists) {
                throw ValidationException::withMessages(['raffle_id' => 'Ya existe un sorteo del evento con la misma fecha de inicio.']);
            }
        }

        DB::transaction(function () use ($event, $raffle, $actor) {
            $position = ($event->raffles()->max('event_raffle.position') ?? 0) + 1;
            $event->raffles()->attach($raffle->id, [
                'position'   => $position,
                'linked_at'  => now(),
                'linked_by'  => $actor->id,
            ]);
            if ($event->status === 'draft') {
                $event->update(['status' => strtotime($event->start_date) <= time() ? 'active' : 'scheduled']);
            }
        });
    }
}