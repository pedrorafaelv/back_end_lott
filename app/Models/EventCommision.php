<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventCommission extends Model
{
    protected $fillable = ['event_id','raffle_id','host_id','base_amount','percent','commission_amount','currency_id','paid_at'];
    protected $casts = [
        'base_amount' => 'decimal:2',
        'percent' => 'decimal:2',
        'commission_amount' => 'decimal:2',
        'paid_at' => 'datetime',
        'currency_id' => 'integer',

    ];

    public function event(): BelongsTo   { return $this->belongsTo(Event::class); }
    public function raffle(): BelongsTo  { return $this->belongsTo(Raffle::class); }
    public function host(): BelongsTo    { return $this->belongsTo(User::class, 'host_id'); }
    public function currency(): BelongsTo { return $this->belongsTo(Currency::class, 'currency_id'); }
}