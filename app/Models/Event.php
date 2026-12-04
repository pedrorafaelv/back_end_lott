<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Event extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $fillable = [
        'user_id','name','description','status','time_zone',
        'start_date','end_date','closing_at','closed_at',
        'cancelled_at','cancelled_reason',
        'commission_percent','commission_level_id','commission_level_user_id',
        'privacy',
    ];

    protected $casts = [
        'start_date'         => 'datetime',
        'end_date'           => 'datetime',
        'closing_at'         => 'datetime',
        'closed_at'          => 'datetime',
        'cancelled_at'       => 'datetime',
        'commission_percent' => 'decimal:2',
        'privacy'            => 'integer',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name','description','status','time_zone','start_date','end_date',
                       'cancelled_at','cancelled_reason','commission_percent','privacy'])
            ->logOnlyDirty()
            ->useLogName('event');
    }

    // Relaciones
    public function host(): BelongsTo { return $this->belongsTo(User::class, 'user_id'); }
    public function commissionLevel(): BelongsTo { return $this->belongsTo(Level::class, 'commission_level_id'); }
    public function commissionLevelUser(): BelongsTo { return $this->belongsTo(LevelUser::class, 'commission_level_user_id'); }

    public function raffles(): BelongsToMany
    {
        return $this->belongsToMany(Raffle::class)
            ->using(EventRaffle::class)
            ->withPivot('position','linked_at','linked_by')
            ->orderBy('raffles.start_date');
    }

    public function invitations(): HasMany { return $this->hasMany(EventInvitation::class); }

    // Scopes
    public function scopeActive($q)    { return $q->where('status','active'); }
    public function scopeClosing($q)   { return $q->where('status','closing'); }
    public function scopeOwnedBy($q, $userId) { return $q->where('user_id',$userId); }

    // ¿Tiene raffles en curso?
    public function hasRunningRaffle(): bool
    {
        return $this->raffles()
            ->whereIn('raffles.status', ['active','closing'])
            ->exists();
    }
}