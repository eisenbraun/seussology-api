<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BookCharacterSeeder extends Seeder
{
    /**
     * Pivot rows linking books to characters.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function rows(): array
    {
        return [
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
            ['book_id' => 5, 'character_id' => 26],

            ['book_id' => 6, 'character_id' => 27],

            ['book_id' => 7, 'character_id' => 5],
            ['book_id' => 7, 'character_id' => 6],
            ['book_id' => 7, 'character_id' => 15],
            ['book_id' => 7, 'character_id' => 28],
            ['book_id' => 7, 'character_id' => 29],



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
        ];
    }

    public function run(): void
    {
        DB::table('book_character')->insert(static::rows());
    }
}
