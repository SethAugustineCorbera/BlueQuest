<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (Schema::hasTable('crossword_leaderboard')) {
            return;
        }

        Schema::create('crossword_leaderboard', function (Blueprint $table) {
            $table->id();

            // Connect to users.id
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            $table->integer('score')->default(0);

            // Connect to games.game_id
            $table->foreignId('game_id')->constrained('games', 'game_id')->onDelete('cascade');

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::table('crossword_leaderboard', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['game_id']);
        });

        Schema::dropIfExists('crossword_leaderboard');
    }
};
