<?php

namespace Database\Seeders;

use App\Support\Sandbox;
use Database\Seeders\V1\V1DatabaseSeeder;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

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
            CharacterStorySeeder::class,
            BookCharacterSeeder::class,
            QuoteSeeder::class,
        ]);

        // Sandboxes only serve v2, so their template doesn't need the v1 data.
        if (DB::getDefaultConnection() !== Sandbox::TEMPLATE_CONNECTION) {
            $this->call(V1DatabaseSeeder::class);
        }
    }
}
