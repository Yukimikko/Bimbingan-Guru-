<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('class_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->nullable()->constrained('student')->onDelete('cascade');
            $table->foreignId('tutor_id')->nullable()->constrained('tutor')->onDelete('cascade');
            $table->foreignId('class_package_id')->nullable()->constrained('class_packages')->onDelete('cascade');
            $table->foreignId('subject_id')->nullable()->constrained('subject')->onDelete('cascade');
            $table->enum('mode', ['online', 'offline'])->nullable();
            $table->text('address')->nullable();
            $table->enum('payment_status', ['paid', 'pending', 'expired'])->nullable();
            $table->date('order_date')->nullable();
            $table->date('start_date')->nullable();
            $table->enum('status', ['active', 'completed', 'canceled'])->nullable();
        });
    }

    public function down(): void {
        Schema::dropIfExists('class_orders');
    }
};
