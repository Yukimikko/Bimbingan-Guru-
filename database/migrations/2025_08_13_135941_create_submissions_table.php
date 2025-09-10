<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('material_id')->nullable()->constrained('materials')->onDelete('cascade');
            $table->foreignId('student_id')->nullable()->constrained('student')->onDelete('cascade');
            $table->string('file_path', 255)->nullable();
            $table->dateTime('submitted_at')->nullable();
            $table->string('grade', 10)->nullable();
            $table->text('feedback')->nullable();
        });
    }

    public function down(): void {
        Schema::dropIfExists('submissions');
    }
};
