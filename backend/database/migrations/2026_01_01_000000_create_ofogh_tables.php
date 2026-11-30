<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained('teachers')->cascadeOnDelete();
            $table->string('first_name', 60);
            $table->string('last_name', 60);
            $table->string('nickname', 60);
            $table->char('token', 48)->unique();
        });
        Schema::create('worksheets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained('teachers')->cascadeOnDelete();
            $table->json('puzzle');
            $table->json('students');
            $table->string('status')->default('queued');
            $table->timestamps();
        });
        Schema::create('rounds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->timestamp('started_at');
            $table->timestamp('ended_at')->nullable();
        });
        Schema::create('attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('round_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('position');
            $table->unsignedTinyInteger('factor');
            $table->unsignedTinyInteger('multiplier');
            $table->boolean('review');
            $table->dateTime('shown_at', 3)->nullable();
            $table->unsignedTinyInteger('answer')->nullable();
            $table->unsignedSmallInteger('elapsed_ms')->nullable();
            $table->string('outcome', 12)->nullable();
            $table->unique(['round_id', 'position']);
        });
    }

    public function down(): void
    {
        foreach (['attempts', 'rounds', 'worksheets', 'students'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
