<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('sports_teams', function (Blueprint $table) {
            $table->id();
            $table->string('sport');
            $table->string('division');
            $table->string('coach');
            $table->integer('members')->default(0);
            $table->string('status')->default('Active'); // Active / Training
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('sports_teams');
    }
};
