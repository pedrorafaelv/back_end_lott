<?php
namespace App\Services;

use App\Models\Event;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EventService
{
    public function create(User $host, array $data): Event
    {
        $current = $host->levelUserCurrent;
        if (!$current || !$current->level) {
            throw ValidationException::withMessages(['level' => 'El anfitrión no tiene nivel vigente.']);
        }
        if ($host->is_admin === false && strtotime($data['start_date']) < time()) {
            throw ValidationException::withMessages(['start_date' => 'Solo el admin puede crear eventos en el pasado.']);
        }
        return DB::transaction(function () use ($host, $data, $current) {
            return Event::create([
                'user_id'                  => $host->id,
                'name'                     => $data['name'],
                'description'              => $data['description'] ?? null,
                'status'                   => 'draft',
                'time_zone'                => $data['time_zone'],
                'start_date'               => $data['start_date'],
                'end_date'                 => $data['end_date'],
                'privacy'                  => $data['privacy'],
                'commission_percent'       => $current->level->event_commission_percent,
                'commission_level_id'      => $current->level->id,
                'commission_level_user_id' => $current->id,
            ]);
        });
    }

    public function update(Event $event, array $data): Event
    {
        if (in_array($event->status, ['closed','cancelled'], true)) {
            throw ValidationException::withMessages(['status' => 'El evento no se puede editar en su estado actual.']);
        }
        if ($event->raffles()->exists() && (isset($data['time_zone']) || isset($data['start_date']))) {
            throw ValidationException::withMessages(['time_zone' => 'No se puede cambiar zona horaria ni fecha de inicio con sorteos vinculados.']);
        }
        $event->update($data);
        return $event->refresh();
    }

    public function extend(Event $event, array $data): Event
    {
        if (!in_array($event->status, ['scheduled','active','closing'], true)) {
            throw ValidationException::withMessages(['status' => 'El evento no admite ampliación en su estado actual.']);
        }
        $newEnd = $data['end_date'];
        $newStart = $data['start_date'] ?? $event->start_date;

        // No reducir por debajo de start_date del último raffle vinculado
        $lastRaffleStart = $event->raffles()->max('start_date');
        if ($lastRaffleStart && $newEnd < $lastRaffleStart) {
            throw ValidationException::withMessages(['end_date' => 'La nueva fecha de fin es anterior al inicio de un sorteo vinculado.']);
        }
        // Si estaba en closing, no permitir end_date en el pasado
        if ($event->status === 'closing' && strtotime($newEnd) < time()) {
            throw ValidationException::withMessages(['end_date' => 'La nueva fecha de fin no puede estar en el pasado.']);
        }
        $event->update(['start_date' => $newStart, 'end_date' => $newEnd]);

        if ($event->status === 'closing' && strtotime($newEnd) >= time()) {
            $event->update(['status' => 'active', 'closing_at' => null]);
        }
        return $event->refresh();
    }

    public function close(Event $event, ?string $reason = null): Event
    {
        if (in_array($event->status, ['closed','cancelled'], true)) {
            throw ValidationException::withMessages(['status' => 'El evento ya está cerrado o cancelado.']);
        }
        return DB::transaction(function () use ($event, $reason) {
            if ($event->hasRunningRaffle()) {
                $event->update(['status' => 'closing', 'closing_at' => now()]);
                return $event->refresh();
            }
            // Cancelar raffles pendientes
            foreach ($event->raffles()->whereIn('raffles.status', ['draft','scheduled'])->get() as $raffle) {
                app(RaffleService::class)->cancel($raffle, $reason ?? 'Evento cerrado');
            }
            $event->update(['status' => 'closed', 'closed_at' => now()]);
            return $event->refresh();
        });
    }

    public function cancel(Event $event, string $reason): Event
    {
        if (in_array($event->status, ['closed','cancelled'], true)) {
            throw ValidationException::withMessages(['status' => 'El evento ya está cerrado o cancelado.']);
        }
        return DB::transaction(function () use ($event, $reason) {
            foreach ($event->raffles()->whereNotIn('raffles.status', ['finished','cancelled'])->get() as $raffle) {
                app(RaffleService::class)->cancel($raffle, $reason);
            }
            $event->update([
                'status' => 'cancelled',
                'cancelled_at' => now(),
                'cancelled_reason' => $reason,
            ]);
            return $event->refresh();
        });
    }
}