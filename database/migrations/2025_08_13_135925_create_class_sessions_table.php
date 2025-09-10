<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('class_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_order_id')->nullable()->constrained('class_orders')->onDelete('cascade');
            $table->integer('session_number')->nullable();
            $table->date('date')->nullable();
            $table->time('time_start')->nullable();
            $table->time('time_end')->nullable();
            $table->string('zoom_link', 255)->nullable();
            $table->string('qr_code_path', 255)->nullable();
            $table->boolean('is_completed')->default(0);
        });
    }

    public function down(): void {
        Schema::dropIfExists('class_sessions');
    }
};
