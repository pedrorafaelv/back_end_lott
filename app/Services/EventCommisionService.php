<?php
namespace App\Services;

use App\Models\Event;
use App\Models\EventCommission;
use App\Models\Raffle;

class EventCommissionService
{
    public function payForRaffle(Raffle $raffle): void
    {
        $event = $raffle->event();
        if (!$event) return;
        if (!in_array($raffle->status, ['finished'], true)) return;
        if (EventCommission::where('raffle_id', $raffle->id)->exists()) return; // idempotencia
        if (!$raffle->winner && !$raffle->full_winner) return;

        $base = (float) $raffle->total_amount;
        $percent = (float) $event->commission_percent;
        $amount = round($base * $percent / 100, 2);
        if ($amount <= 0) return;

        EventCommission::create([
            'event_id'          => $event->id,
            'raffle_id'         => $raffle->id,
            'host_id'           => $event->user_id,
            'base_amount'       => $base,
            'percent'           => $percent,
            'commission_amount' => $amount,
            'currency_id'       => $raffle->currency_id,
            'paid_at'           => now(),
        ]);

        app(AccountService::class)->creditHostCommission(
            $event->user_id,
            (int) $raffle->currency_id,    // ⚠️ mismo mapeo que arriba
            $amount,
            $raffle->id,
            "Comisión evento {$event->name} - sorteo {$raffle->name}"
        );
    }
}