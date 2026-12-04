<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Message extends Model
{
    protected $fillable = ['conversation_id','sender_id','receiver_id','body','type','meta','read_at'];
    protected $casts = ['meta' => 'array', 'read_at' => 'datetime'];

    public function conversation(): BelongsTo { return $this->belongsTo(Conversation::class); }
    public function sender(): BelongsTo       { return $this->belongsTo(User::class, 'sender_id'); }
    public function receiver(): BelongsTo     { return $this->belongsTo(User::class, 'receiver_id'); }
}