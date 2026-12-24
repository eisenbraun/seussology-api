<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tables for the v1 API, kept separate from v2's so that v1 keeps serving its
 * original data. Columns match v1's original migrations.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('v1_books', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('title_sort');
            $table->year('year_published');
            $table->text('description');
            $table->string('image')->nullable();
        });

        Schema::create('v1_characters', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description');
        });

        Schema::create('v1_quotes', function (Blueprint $table) {
            $table->id();
            $table->text('text');
            $table->foreignId('book_id')->constrained('v1_books');
        });

        Schema::create('v1_book_character', function (Blueprint $table) {
            $table->id();
            $table->foreignId('book_id')->constrained('v1_books');
            $table->foreignId('character_id')->constrained('v1_characters');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('v1_book_character');
        Schema::dropIfExists('v1_quotes');
        Schema::dropIfExists('v1_characters');
        Schema::dropIfExists('v1_books');
    }
};
