<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->nullable();
            $table->string('email', 100)->nullable()->unique();
            $table->string('password', 255)->nullable();
            $table->string('phone_number', 20)->nullable();
            $table->enum('level', ['1','2','3','4'])->nullable();
            $table->string('profile_photo', 255)->nullable();
            $table->dateTime('email_verified_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('user');
    }
};
