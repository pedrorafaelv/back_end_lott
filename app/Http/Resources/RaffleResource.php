<?php
namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class RaffleResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'           => $this->id,
            'name'         => $this->name,
            'description'  => $this->description,
            'status'       => $this->status,
            'user_id'      => $this->user_id,
            'group_id'     => $this->group_id,
            'total_amount' => (float) $this->total_amount,
            'card_amount'  => (float) $this->card_amount,
            'currency'     => $this->currency_id,
            'privacy'      => $this->privacy,
            'start_date'   => $this->start_date?->toIso8601String(),
            'end_date'     => $this->end_date?->toIso8601String(),
            'scheduled_date' => $this->scheduled_date?->toIso8601String(),
            'time_zone'    => $this->time_zone,
        ];
    }
}