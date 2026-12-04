<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');                 // anfitrión
            $table->string('name', 100);
            $table->string('description', 255)->nullable();
            $table->enum('status', ['draft','scheduled','active','closing','closed','cancelled'])
                  ->default('draft')->index();
            $table->string('time_zone', 64);
            $table->timestamp('start_date');
            $table->timestamp('end_date');
            $table->timestamp('closing_at')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->string('cancelled_reason', 255)->nullable();
            $table->decimal('commission_percent', 5, 2);
            $table->foreignId('commission_level_id')->constrained('levels');
            $table->unsignedBigInteger('commission_level_user_id');
            $table->tinyInteger('privacy')->default(0);
            $table->timestamps();
            $table->softDeletes();
            $table->index(['status', 'start_date']);
            $table->index('privacy');
        });
    }
    public function down(): void { Schema::dropIfExists('events'); }
};