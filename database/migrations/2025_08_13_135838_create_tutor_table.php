<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('tutor', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->text('bio')->nullable();
            $table->string('education', 100)->nullable();
            $table->integer('experience_years')->nullable();
            $table->string('specialization', 100)->nullable();
            $table->enum('mode', ['online', 'offline'])->nullable();
            $table->decimal('hourly_rate', 10, 2)->nullable();
            $table->boolean('is_verified')->default(0);
            $table->boolean('profile_complete')->default(0);
            $table->decimal('location_lat', 10, 8)->nullable();
            $table->decimal('location_lng', 11, 8)->nullable();
        });
    }

    public function down(): void {
        Schema::dropIfExists('tutor');
    }
};
