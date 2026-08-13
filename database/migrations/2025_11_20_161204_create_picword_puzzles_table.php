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
        Schema::create('picword_puzzles', function (Blueprint $table) {
            $table->id();
            $table->string('difficulty'); // easy, medium, hard
            $table->json('images'); // Array of image paths
            $table->string('word'); // The answer word
            $table->json('hints'); // Array of hints
            $table->integer('order')->default(0); // Order of puzzles
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('picword_puzzles');
    }
};
