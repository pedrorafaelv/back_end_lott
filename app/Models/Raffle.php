<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class Raffle extends Model
{
    use HasFactory;

    protected $fillable = [
        'name','description','user_id','group_id','groupficha_id',
        'total_amount','card_amount','currency_id','minimun_play','maximun_play',
        'maximun_user_play','minimun_user_play','retention_percent','retention_amount',
        'admin_retention_percent','admin_retention_amount','raffle_type','privacy',
        'reward_line','percent_line','reward_full','allow_bots','allow_promotional_bet',
        'percent_full','admin_user','scheduled_date','scheduled_date_utc','scheduled_hour',
        'start_hour','end_hour','time_zone','winner','full_winner','start_date',
        'min_players_reached_at','end_date','status',
    ];

    protected $casts = [
        'start_date'     => 'datetime',
        'end_date'       => 'datetime',
        'scheduled_date' => 'datetime',
        'scheduled_date_utc' => 'datetime',
        'total_amount'   => 'decimal:2',
        'card_amount'    => 'decimal:2',
        'status'         => 'string',           // ← corregido
        'privacy'        => 'integer',
        'raffle_type'    => 'integer',
        'currency_id'      => 'integer',
    ];

    // Relaciones
    public function user(): BelongsTo   { return $this->belongsTo(User::class, 'user_id'); }
    public function admin(): BelongsTo  { return $this->belongsTo(User::class, 'admin_user'); }
    public function group(): BelongsTo  { return $this->belongsTo(Group::class, 'group_id'); }
    public function currencyModel(): BelongsTo{ return $this->belongsTo(Currency::class, 'currency_id');}


    public function cards(): BelongsToMany { return $this->belongsToMany(Card::class); }
    public function fichas(): BelongsToMany { return $this->belongsToMany(Ficha::class); }

    public function cardRaffles(): HasMany { return $this->hasMany(CardRaffle::class); } // ← nuevo, para "sin cartones comprados"
    public function hasPurchasedCards(): bool { return $this->cardRaffles()->exists(); }

    public function events(): BelongsToMany
    {
        return $this->belongsToMany(Event::class)
            ->using(EventRaffle::class)
            ->withPivot('position','linked_at','linked_by');
    }

    public function event(): ?Event
    {
        return $this->events()->first();
    }

    public function isLinkedToEvent(): bool { return $this->events()->exists(); }

    // Scopes
    public function scopeActive($q)    { return $q->where('status','active'); }
    public function scopeFinished($q)  { return $q->where('status','finished'); }
    public function scopeUpcoming($q)  { return $q->where('status','scheduled'); }

    protected static function booted(): void
    {
        static::saving(function (Raffle $raffle) {
            if ($raffle->scheduled_date) {
                $raffle->scheduled_hour = Carbon::parse($raffle->scheduled_date, 'UTC')->format('H:i:s');
            }
        });
    }

    
}