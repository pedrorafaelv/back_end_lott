<?php
namespace App\Jobs;

use App\Models\Event;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class FinalizeEventsIfDone implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(): void
    {
        $candidates = Event::where('status','closing')->get();
        foreach ($candidates as $event) {
            $running = $event->raffles()
                ->whereIn('raffles.status', ['active','closing','scheduled','draft'])
                ->exists();
            if (!$running) {
                $event->update(['status' => 'closed', 'closed_at' => now()]);
            }
        }
    }
}