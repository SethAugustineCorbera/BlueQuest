<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::create('games', function (Blueprint $table) {
        $table->id('game_id');
        $table->string('title');        // quiz, crossword, 4pic1word
        $table->string('game_type');    // trivia, puzzle, puzzle
        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('games');
}

};
