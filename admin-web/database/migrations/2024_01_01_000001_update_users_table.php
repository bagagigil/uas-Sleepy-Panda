<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('gender', ['male', 'female'])->nullable()->after('email');
            $table->string('phone')->nullable()->after('gender');
            $table->enum('status', ['active', 'inactive'])->default('active')->after('phone');
            $table->decimal('avg_sleep_duration', 5, 2)->nullable()->after('status');
            $table->integer('sleep_quality')->nullable()->after('avg_sleep_duration');
            $table->timestamp('last_active')->nullable()->after('sleep_quality');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['gender', 'phone', 'status', 'avg_sleep_duration', 'sleep_quality', 'last_active']);
        });
    }
};
