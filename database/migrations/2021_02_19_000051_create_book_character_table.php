<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class CreateBookCharacterTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('book_character', function (Blueprint $table) {
            $table->id();
            $table->foreignId('book_id');
            $table->foreignId('character_id');
            $table->timestamps();

            $table->foreign('book_id')->references('id')->on('books');
            $table->foreign('character_id')->references('id')->on('characters');
        });

        DB::table('book_character')->insert([
            ['book_id' => 1, 'character_id' => 1],
            ['book_id' => 1, 'character_id' => 2],
            ['book_id' => 27, 'character_id' => 3],
            ['book_id' => 27, 'character_id' => 4],
            ['book_id' => 27, 'character_id' => 5],
            ['book_id' => 27, 'character_id' => 6],
            ['book_id' => 27, 'character_id' => 7],
            ['book_id' => 27, 'character_id' => 8],
            ['book_id' => 27, 'character_id' => 9],
            ['book_id' => 27, 'character_id' => 10],
            ['book_id' => 27, 'character_id' => 11],
            ['book_id' => 27, 'character_id' => 12],
            ['book_id' => 27, 'character_id' => 13],
            ['book_id' => 27, 'character_id' => 14],
            ['book_id' => 27, 'character_id' => 15],
            ['book_id' => 27, 'character_id' => 16],
            ['book_id' => 27, 'character_id' => 17],
            ['book_id' => 27, 'character_id' => 18],
            ['book_id' => 7, 'character_id' => 19],
            ['book_id' => 7, 'character_id' => 20],
            ['book_id' => 7, 'character_id' => 21],
            ['book_id' => 7, 'character_id' => 22]
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('book_character');
    }
}
