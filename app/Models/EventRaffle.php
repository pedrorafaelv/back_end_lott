<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class EventRaffle extends Pivot
{
    use LogsActivity;

    protected $table = 'event_raffle';
    public $incrementing = true;
    public $timestamps = true;

    protected $fillable = ['event_id','raffle_id','position','linked_at','linked_by'];
    protected $casts = ['linked_at' => 'datetime'];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logOnly(['event_id','raffle_id','position'])->useLogName('event_raffle');
    }
}