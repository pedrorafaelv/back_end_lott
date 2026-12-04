<?php
namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EventResource extends JsonResource
{
    public function toArray($request): array
    {
        $user = $request->user();
        return [
            'id'                  => $this->id,
            'name'                => $this->name,
            'description'         => $this->description,
            'status'              => $this->status,
            'time_zone'           => $this->time_zone,
            'start_date'          => $this->start_date?->toIso8601String(),
            'end_date'            => $this->end_date?->toIso8601String(),
            'privacy'             => $this->privacy,
            'commission_percent'  => (float) $this->commission_percent,
            'host'                => ['id' => $this->host?->id, 'name' => $this->host?->name],
            'raffles_count'       => $this->whenCounted('raffles'),
            'can'                 => $user ? [
                'update' => $user->can('update', $this->resource),
                'manage' => $user->can('manage', $this->resource),
                'close'  => $user->can('close', $this->resource),
                'cancel' => $user->can('cancel', $this->resource),
            ] : null,
        ];
    }
}