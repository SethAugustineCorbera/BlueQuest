<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('quiz_questions', function (Blueprint $table) {
            $table->id();
            $table->string('difficulty'); // easy, medium, hard
            $table->string('question');
            $table->string('image')->nullable();
            $table->string('question_type'); // text_answer, true_false, multiple_choice
            $table->text('answer')->nullable(); // For text_answer type
            $table->boolean('correct')->nullable(); // For true_false type
            $table->json('answers')->nullable(); // For multiple_choice type (array of options)
            $table->integer('correct_index')->nullable(); // For multiple_choice type (index of correct answer)
            $table->integer('order')->default(0); // Order of questions
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quiz_questions');
    }
};
