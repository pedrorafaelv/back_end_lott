<?php
namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EventDetailResource extends JsonResource
{
    public function toArray($request): array
    {
        $base = (new EventResource($this->resource))->toArray($request);
        return array_merge($base, [
            'closing_at'     => $this->closing_at?->toIso8601String(),
            'closed_at'      => $this->closed_at?->toIso8601String(),
            'cancelled_at'   => $this->cancelled_at?->toIso8601String(),
            'cancelled_reason' => $this->cancelled_reason,
            'commission_level' => $this->commissionLevel?->only(['id','name','slug']),
            'raffles'        => RaffleResource::collection($this->whenLoaded('raffles')),
            'invitations'    => EventInvitationResource::collection($this->whenLoaded('invitations')),
        ]);
    }
}