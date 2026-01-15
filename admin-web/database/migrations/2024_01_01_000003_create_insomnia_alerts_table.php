<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('insomnia_alerts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->integer('hours_without_sleep'); // jam tidak tidur
            $table->integer('avg_duration_minutes'); // rata-rata durasi tidur dalam menit
            $table->text('status_message'); // pesan status
            $table->boolean('is_resolved')->default(false);
            $table->timestamp('alerted_at');
            $table->timestamps();
            
            $table->index(['user_id', 'is_resolved']);
            $table->index('alerted_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('insomnia_alerts');
    }
};
