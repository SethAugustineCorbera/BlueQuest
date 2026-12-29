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
        Schema::create('crossword_words', function (Blueprint $table) {
            $table->id();
            $table->string('difficulty'); // easy, medium, hard
            $table->json('words'); // Array of words to find
            $table->integer('grid_size'); // Grid size (e.g., 10, 15)
            $table->integer('time_limit')->default(600); // Time limit in seconds
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('crossword_words');
    }
};
