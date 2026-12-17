<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('teacher_games', function (Blueprint $table) {
            $table->unsignedBigInteger('teacher_id');
            $table->string('game', 32);
            $table->boolean('enabled');
            $table->primary(['teacher_id', 'game']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teacher_games');
    }
};
