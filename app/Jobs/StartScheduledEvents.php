<?php
namespace App\Jobs;

use App\Models\Event;
use App\Models\Raffle;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class StartScheduledEvents implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(): void
    {
        Event::where('status','scheduled')->where('start_date','<=',now())
            ->update(['status' => 'active']);
        Raffle::where('status','scheduled')->where(function($q){
                $q->where('start_date','<=',now())->orWhere('scheduled_date','<=',now());
            })->update(['status' => 'active']);
    }
}