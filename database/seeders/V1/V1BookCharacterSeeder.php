<?php

namespace Database\Seeders\V1;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Frozen copy of the v1 seed data (main branch). Do not edit: v1 must keep
 * serving exactly what it always has.
 */
class V1BookCharacterSeeder extends Seeder
{
    /**
     * Seed v1 links between books and characters.
     */
    public function run(): void
    {
        DB::table('v1_book_character')->insert([
            ['book_id' => 1, 'character_id' => 1],
            ['book_id' => 1, 'character_id' => 2],
            ['book_id' => 1, 'character_id' => 3],
            ['book_id' => 1, 'character_id' => 4],

            ['book_id' => 2, 'character_id' => 5],
            ['book_id' => 2, 'character_id' => 6],
            ['book_id' => 2, 'character_id' => 7],
            ['book_id' => 2, 'character_id' => 8],
            ['book_id' => 2, 'character_id' => 9],
            ['book_id' => 2, 'character_id' => 10],
            ['book_id' => 2, 'character_id' => 11],
            ['book_id' => 2, 'character_id' => 12],
            ['book_id' => 2, 'character_id' => 13],
            ['book_id' => 2, 'character_id' => 14],
            ['book_id' => 2, 'character_id' => 15],
            ['book_id' => 2, 'character_id' => 16],

            ['book_id' => 3, 'character_id' => 17],
            ['book_id' => 3, 'character_id' => 18],
            ['book_id' => 3, 'character_id' => 19],
            ['book_id' => 3, 'character_id' => 20],
            ['book_id' => 3, 'character_id' => 21],
            ['book_id' => 3, 'character_id' => 22],

            ['book_id' => 4, 'character_id' => 23],
            ['book_id' => 4, 'character_id' => 24],

            ['book_id' => 5, 'character_id' => 25],
            ['book_id' => 5, 'character_id' => 1],



            // ['book_id' => 27, 'character_id' => 3],
            // ['book_id' => 27, 'character_id' => 4],
            // ['book_id' => 27, 'character_id' => 5],
            // ['book_id' => 27, 'character_id' => 6],
            // ['book_id' => 27, 'character_id' => 7],
            // ['book_id' => 27, 'character_id' => 8],
            // ['book_id' => 27, 'character_id' => 9],
            // ['book_id' => 27, 'character_id' => 10],
            // ['book_id' => 27, 'character_id' => 11],
            // ['book_id' => 27, 'character_id' => 12],
            // ['book_id' => 27, 'character_id' => 13],
            // ['book_id' => 27, 'character_id' => 14],
            // ['book_id' => 27, 'character_id' => 15],
            // ['book_id' => 27, 'character_id' => 16],
            // ['book_id' => 27, 'character_id' => 17],
            // ['book_id' => 27, 'character_id' => 18],
            // ['book_id' => 2, 'character_id' => 19],
            // ['book_id' => 7, 'character_id' => 19],
            // ['book_id' => 7, 'character_id' => 20],
            // ['book_id' => 7, 'character_id' => 21],
            // ['book_id' => 7, 'character_id' => 22],
            // ['book_id' => 7, 'character_id' => 23],
            // ['book_id' => 7, 'character_id' => 24],
            // ['book_id' => 7, 'character_id' => 25],
            // ['book_id' => 7, 'character_id' => 26],
            // ['book_id' => 7, 'character_id' => 27],
        ]);
    }
}
