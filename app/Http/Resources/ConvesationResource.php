<?php
namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ConversationResource extends JsonResource
{
    public function toArray($request): array
    {
        $me = $request->user();
        $other = $this->user_one_id === $me->id ? $this->userTwo : $this->userOne;
        return [
            'id'              => $this->id,
            'other_user'      => ['id' => $other?->id, 'name' => $other?->name],
            'last_message_at' => $this->last_message_at?->toIso8601String(),
        ];
    }
}