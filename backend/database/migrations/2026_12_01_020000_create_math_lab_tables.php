<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('lab_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->string('skill', 40);
            $table->char('problem_key', 64);
            $table->json('problem');
            $table->unsignedSmallInteger('stage')->default(0);
            $table->boolean('had_help')->default(false);
            $table->boolean('review')->default(false);
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->index(['student_id', 'skill', 'completed_at']);
        });
        Schema::create('lab_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lab_question_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('stage');
            $table->string('stage_key', 40);
            $table->string('outcome', 12);
            $table->json('answer')->nullable();
            $table->timestamp('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lab_events');
        Schema::dropIfExists('lab_questions');
    }
};
