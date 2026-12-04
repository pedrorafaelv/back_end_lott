<?php
namespace App\Services;

use App\Models\CardRaffle;
use App\Models\Raffle;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RaffleService
{
    public function cancel(Raffle $raffle, string $reason): void
    {
        DB::transaction(function () use ($raffle, $reason) {
            $raffle->update([
                'status' => 'cancelled',
                'end_date' => now(),
            ]);
            $cards = CardRaffle::where('raffle_id', $raffle->id)
                ->where('status', 'active')
                ->get();
            foreach ($cards as $cr) {
                $cr->update([
                    'status' => 'cancelled',
                    'cancelled_at' => now(),
                    'cancelled_reason' => $reason,
                ]);
                // Reembolso por cartón
                app(AccountService::class)->refundCard($cr, $raffle);
            }
        });
    }

    public function finish(Raffle $raffle): void
    {
        DB::transaction(function () use ($raffle) {
            $raffle->update(['status' => 'finished']);
        });
        // Pago de comisión (idempotente)
        app(EventCommissionService::class)->payForRaffle($raffle);
    }
}