<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (Schema::hasTable('quiz_leaderboard')) {
            return;
        }

        Schema::create('quiz_leaderboard', function (Blueprint $table) {
            $table->id();

            // Connect to users.id (use foreignId for clarity)
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            $table->integer('score')->default(0);

            // Connect to games.game_id (explicit reference to games.game_id)
            $table->foreignId('game_id')->constrained('games', 'game_id')->onDelete('cascade');

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::table('quiz_leaderboard', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['game_id']);
        });

        Schema::dropIfExists('quiz_leaderboard');
    }
};
