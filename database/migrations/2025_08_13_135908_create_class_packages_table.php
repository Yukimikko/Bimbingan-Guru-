<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('class_packages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tutor_id')->nullable()->constrained('tutor')->onDelete('cascade');
            $table->foreignId('subject_id')->nullable()->constrained('subject')->onDelete('cascade');
            $table->string('title', 100)->nullable();
            $table->integer('total_sessions')->nullable();
            $table->decimal('price', 10, 2)->nullable();
            $table->text('description')->nullable();
        });
    }

    public function down(): void {
        Schema::dropIfExists('class_packages');
    }
};
