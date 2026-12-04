<?php
namespace App\Services;

use App\Models\Account;
use App\Models\CardRaffle;
use App\Models\Raffle;

class AccountService
{
    public function refundCard(CardRaffle $cr, Raffle $raffle): void
    {
        $amount = (float) $raffle->card_amount;
        Account::create([
            'user_id'        => $cr->user_id,
            'currency_id'    => 1,                 // ⚠️ asumo moneda 1; si no, mapear
            'amount'         => $amount,
            'credit'         => $amount,
            'deposit'        => 0,
            'withdrawal'     => 0,
            'via_id'         => 5,                 // refund
            'raffle_id'      => $raffle->id,
            'description'    => 'Reembolso por cancelación de sorteo',
            'reference_type' => 'card_raffle_refund',
            'reference_id'   => $raffle->id,
        ]);
    }

    public function creditHostCommission(int $hostId, int $currencyId, float $amount, int $raffleId, string $description): void
    {
        Account::create([
            'user_id'        => $hostId,
            'currency_id'    => $currencyId,
            'amount'         => $amount,
            'credit'         => $amount,
            'deposit'        => 0,
            'withdrawal'     => 0,
            'via_id'         => 9,                 // commission
            'raffle_id'      => $raffleId,
            'description'    => $description,
            'reference_type' => 'event_host_commission',
            'reference_id'   => $raffleId,
        ]);
    }
}