<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StorySeeder extends Seeder
{
    /**
     * One story per book for now, built from the book data.
     * Books that collect several stories will get their own rows here.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function rows(): array
    {
        return array_map(fn (array $book): array => [
            'id' => $book['id'],
            'title' => $book['title'],
            'description' => $book['description'],
            'book_id' => $book['id'],
        ], BookSeeder::rows());
    }

    public function run(): void
    {
        DB::table('stories')->insert(static::rows());
    }
}
