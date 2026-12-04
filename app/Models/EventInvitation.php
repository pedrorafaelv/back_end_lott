<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class EventInvitation extends Model
{
    use LogsActivity;

    protected $fillable = [
        'event_id','inviter_id','invitee_id','status','code',
        'message','invited_at','responded_at','expires_at',
    ];

    protected $casts = [
        'invited_at'   => 'datetime',
        'responded_at' => 'datetime',
        'expires_at'   => 'datetime',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logOnly(['status'])->useLogName('event_invitation');
    }

    public function event(): BelongsTo      { return $this->belongsTo(Event::class); }
    public function inviter(): BelongsTo    { return $this->belongsTo(User::class, 'inviter_id'); }
    public function invitee(): BelongsTo    { return $this->belongsTo(User::class, 'invitee_id'); }
}