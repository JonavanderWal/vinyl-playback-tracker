<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * De platen in de collectie van een gebruiker.
     */
    public function up(): void
    {
        Schema::create('records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('artist');
            $table->unsignedSmallInteger('release_year')->nullable();
            $table->string('genre', 100)->nullable();
            $table->string('condition', 20)->nullable();
            $table->timestamps();

            // Voor het zoeken van een plaat bij een herkend nummer.
            $table->index(['user_id', 'artist']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('records');
    }
};
