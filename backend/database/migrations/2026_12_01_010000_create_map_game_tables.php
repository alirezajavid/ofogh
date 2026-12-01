<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('map_levels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained('teachers')->cascadeOnDelete();
            $table->string('destination', 100);
            $table->string('address', 500);
            foreach (['origin_lat', 'origin_lng', 'target_lat', 'target_lng'] as $coordinate) {
                $table->decimal($coordinate, 9, 6);
            }
            $table->unsignedSmallInteger('radius');
        });
        Schema::create('map_runs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('map_level_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->decimal('target_lat', 9, 6);
            $table->decimal('target_lng', 9, 6);
            $table->unsignedSmallInteger('radius');
            $table->dateTime('started_at', 3)->nullable();
            $table->unsignedInteger('elapsed_ms')->nullable();
            $table->unsignedTinyInteger('points')->nullable();
            $table->index(['student_id', 'map_level_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('map_runs');
        Schema::dropIfExists('map_levels');
    }
};
