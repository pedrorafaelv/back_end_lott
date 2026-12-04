<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Conversation extends Model
{
    protected $fillable = ['user_one_id','user_two_id','last_message_at'];
    protected $casts = ['last_message_at' => 'datetime'];

    public function userOne(): BelongsTo { return $this->belongsTo(User::class, 'user_one_id'); }
    public function userTwo(): BelongsTo { return $this->belongsTo(User::class, 'user_two_id'); }
    public function messages(): HasMany  { return $this->hasMany(Message::class); }

    public function scopeForUser($q, int $userId)
    {
        return $q->where('user_one_id', $userId)->orWhere('user_two_id', $userId);
    }

    // Normaliza para que user_one_id < user_two_id
    public static function between(int $a, int $b): self
    {
        [$one, $two] = $a < $b ? [$a, $b] : [$b, $a];
        return self::firstOrCreate(['user_one_id' => $one, 'user_two_id' => $two]);
    }
}