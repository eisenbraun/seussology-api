<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BookCharacterSeeder extends Seeder
{
    /**
     * Book links, derived from the story links in CharacterStorySeeder: a character
     * is in a book when it appears in one of that book's stories.
     *
     * @return array<int, array{book_id: int, character_id: int}>
     */
    public static function rows(): array
    {
        $bookOfStory = array_column(StorySeeder::rows(), 'book_id', 'id');

        return collect(CharacterStorySeeder::rows())
            ->map(fn (array $link): array => ['book_id' => $bookOfStory[$link['story_id']], 'character_id' => $link['character_id']])
            ->unique(fn (array $link): string => $link['book_id'].'-'.$link['character_id'])
            ->sortBy([['book_id', 'asc'], ['character_id', 'asc']])
            ->values()
            ->all();
    }

    public function run(): void
    {
        DB::table('book_character')->insert(static::rows());
    }
}
