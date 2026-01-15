<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sleep_journals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->date('sleep_date');
            $table->time('sleep_time'); // waktu mulai tidur
            $table->time('wake_time'); // waktu bangun
            $table->integer('duration_minutes'); // durasi tidur dalam menit
            $table->integer('quality')->nullable(); // kualitas tidur 0-100
            $table->timestamps();
            
            $table->index(['user_id', 'sleep_date']);
            $table->index('sleep_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sleep_journals');
    }
};
