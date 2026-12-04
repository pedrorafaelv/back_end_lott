<?php
namespace App\Observers;

use App\Models\Raffle;
use Illuminate\Validation\ValidationException;

class RaffleObserver
{
    public function updating(Raffle $raffle): void
    {
        // Solo validar si está vinculado a un evento
        $event = $raffle->event();
        if (!$event) return;

        // 1. No cambiar user_id
        if ($raffle->isDirty('user_id')) {
            throw ValidationException::withMessages([
                'user_id' => 'No se puede cambiar el creador de un sorteo vinculado a un evento.',
            ]);
        }

        // 2. start_date >= event.start_date
        if ($raffle->isDirty('start_date') || $raffle->isDirty('scheduled_date')) {
            $newStart = $raffle->start_date ?? $raffle->scheduled_date;
            if ($newStart && $newStart < $event->start_date) {
                throw ValidationException::withMessages([
                    'start_date' => 'El sorteo no puede iniciar antes del evento.',
                ]);
            }
        }

        // 3. Solapamiento (opción 4: solo start_date iguales)
        if ($raffle->isDirty('start_date') || $raffle->isDirty('scheduled_date')) {
            $newStart = $raffle->start_date ?? $raffle->scheduled_date;
            if ($newStart) {
                $exists = $event->raffles()
                    ->where('raffles.id', '!=', $raffle->id)
                    ->whereIn('raffles.status', ['draft','scheduled','active','closing'])
                    ->where(function ($q) use ($newStart) {
                        $q->where('raffles.start_date', $newStart)
                          ->orWhere('raffles.scheduled_date', $newStart);
                    })
                    ->exists();
                if ($exists) {
                    throw ValidationException::withMessages([
                        'start_date' => 'Ya existe un sorteo del evento con la misma fecha de inicio.',
                    ]);
                }
            }
        }
    }
}