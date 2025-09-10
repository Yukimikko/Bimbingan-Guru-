<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_order_id')->nullable()->constrained('class_orders')->onDelete('cascade');
            $table->decimal('amount', 10, 2)->nullable();
            $table->string('payment_method', 50)->nullable();
            $table->dateTime('paid_at')->nullable();
            $table->string('payment_proof', 255)->nullable();
            $table->enum('status', ['pending', 'confirmed', 'failed'])->nullable();
        });
    }

    public function down(): void {
        Schema::dropIfExists('payments');
    }
};
