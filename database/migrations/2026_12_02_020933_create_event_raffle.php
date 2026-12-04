<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('event_raffle', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            $table->foreignId('raffle_id')->constrained('raffles')->cascadeOnDelete();
            $table->unsignedInteger('position')->default(0);
            $table->timestamp('linked_at');
            $table->foreignId('linked_by')->constrained('users');
            $table->timestamps();
            $table->unique('raffle_id');           // un raffle = un evento
            $table->index(['event_id', 'position']);
        });
    }
    public function down(): void { Schema::dropIfExists('event_raffle'); }
};