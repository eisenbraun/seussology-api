<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database. Order matters: foreign keys point at books and characters.
     */
    public function run(): void
    {
        $this->call([
            BookSeeder::class,
            StorySeeder::class,
            CharacterSeeder::class,
            BookCharacterSeeder::class,
            QuoteSeeder::class,
        ]);
    }
}
