<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('event_commissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained('events');
            $table->foreignId('raffle_id')->constrained('raffles');
            $table->foreignId('host_id')->constrained('users');
            $table->decimal('base_amount', 12, 2);      // total_amount del raffle
            $table->decimal('percent', 5, 2);
            $table->decimal('commission_amount', 12, 2);
            $table->integer('currency_id')->unsigned();
            $table->timestamp('paid_at');
            $table->timestamps();
            $table->unique('raffle_id');                // una comisión por raffle
        });
    }
    public function down(): void { Schema::dropIfExists('event_commissions'); }
};