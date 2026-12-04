<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('event_invitations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            $table->foreignId('inviter_id')->constrained('users');
            $table->foreignId('invitee_id')->constrained('users');
            $table->enum('status', ['pending','accepted','rejected','expired'])->default('pending');
            $table->string('code', 40)->nullable()->unique();
            $table->text('message')->nullable();
            $table->timestamp('invited_at');
            $table->timestamp('responded_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
            $table->unique(['event_id', 'invitee_id']);
            $table->index(['event_id', 'status']);
        });
    }
    public function down(): void { Schema::dropIfExists('event_invitations'); }
};