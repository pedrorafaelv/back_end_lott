<?php
namespace App\Services;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;

class MessageService
{
    public function send(User $sender, User $receiver, string $body, string $type = 'text', array $meta = []): Message
    {
        $conv = Conversation::between($sender->id, $receiver->id);
        $msg = $conv->messages()->create([
            'sender_id'   => $sender->id,
            'receiver_id' => $receiver->id,
            'body'        => $body,
            'type'        => $type,
            'meta'        => $meta ?: null,
        ]);
        $conv->update(['last_message_at' => now()]);
        return $msg;
    }

    public function systemToUser(User $receiver, string $body, string $type = 'system', array $meta = []): Message
    {
        $admin = User::where('is_admin', true)->first() ?? $receiver;
        return $this->send($admin, $receiver, $body, $type, $meta);
    }
}