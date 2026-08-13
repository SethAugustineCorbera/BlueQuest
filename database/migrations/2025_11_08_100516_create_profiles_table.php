<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('profiles')) {
            return;
        }

        Schema::create('profiles', function (Blueprint $table) {
            $table->id();

            // one profile per user: use foreignId + unique constraint
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->unique('user_id');

            $table->string('username'); // optional quick access to username
            $table->string('image')->nullable();
            $table->date('birth')->nullable();
            $table->text('bio')->nullable();
            $table->integer('points')->nullable()->default(0);
            $table->json('achievements')->nullable(); // store multiple achievements

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
