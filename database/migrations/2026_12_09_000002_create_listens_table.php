<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Luistermomenten: wanneer een gebruiker welke plaat heeft gedraaid.
     */
    public function up(): void
    {
        Schema::create('listens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('record_id')->constrained()->cascadeOnDelete();
            // Wat Audd.io herkende, zodat het bewaard blijft als de plaat wordt aangepast.
            $table->string('recognized_title');
            $table->string('recognized_artist');
            $table->string('recognized_album')->nullable();
            $table->timestamp('listened_at');
            $table->timestamps();

            // Voor de statistieken.
            $table->index(['user_id', 'record_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('listens');
    }
};
