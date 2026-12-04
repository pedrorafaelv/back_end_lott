<?php
namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Resources\Json\JsonResource;

class MessageResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'            => $this->id,
            'conversation_id' => $this->conversation_id,
            'sender_id'     => $this->sender_id,
            'receiver_id'   => $this->receiver_id,
            'body'          => $this->body,
            'type'          => $this->type,
            'meta'          => $this->meta,
            'read_at'       => $this->read_at?->toIso8601String(),
            'created_at'    => $this->created_at?->toIso8601String(),
        ];
    }
}