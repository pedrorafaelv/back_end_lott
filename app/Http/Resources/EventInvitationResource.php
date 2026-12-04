<?php
namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EventInvitationResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'         => $this->id,
            'event_id'   => $this->event_id,
            'inviter'    => ['id' => $this->inviter?->id, 'name' => $this->inviter?->name],
            'invitee'    => ['id' => $this->invitee?->id, 'name' => $this->invitee?->name],
            'status'     => $this->status,
            'code'       => $this->code,
            'message'    => $this->message,
            'invited_at' => $this->invited_at?->toIso8601String(),
            'responded_at' => $this->responded_at?->toIso8601String(),
            'expires_at' => $this->expires_at?->toIso8601String(),
        ];
    }
}