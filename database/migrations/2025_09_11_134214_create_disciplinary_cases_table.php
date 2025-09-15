<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('disciplinary_cases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->string('violation');
            $table->enum('severity', ['Minor', 'Major']);
            $table->enum('status', ['Under Investigation', 'Resolved', 'Hearing Scheduled']);
            $table->timestamp('reported_at')->useCurrent();
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('disciplinary_cases');
    }
};
