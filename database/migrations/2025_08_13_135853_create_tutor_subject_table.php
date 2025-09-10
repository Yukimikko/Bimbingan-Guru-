<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('tutor_subject', function (Blueprint $table) {
            $table->foreignId('tutor_id')->constrained('tutor')->onDelete('cascade');
            $table->foreignId('subject_id')->constrained('subject')->onDelete('cascade');
            $table->primary(['tutor_id', 'subject_id']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('tutor_subject');
    }
};
