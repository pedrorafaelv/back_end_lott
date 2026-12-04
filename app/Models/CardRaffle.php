<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CardRaffle extends Model
{
    protected $table = 'card_raffle';
    protected $fillable = ['card_id','raffle_id','user_id','indice','status','cancelled_at','cancelled_reason','start_date','end_date'];
    protected $casts = ['cancelled_at' => 'datetime','start_date' => 'datetime','end_date' => 'datetime'];

    public function card(): BelongsTo   { return $this->belongsTo(Card::class); }
    public function raffle(): BelongsTo { return $this->belongsTo(Raffle::class); }
    public function user(): BelongsTo   { return $this->belongsTo(User::class); }
}