<?php

namespace Database\Seeders\V1;

use Illuminate\Database\Seeder;

/**
 * Seeds the v1_* tables that back the v1 API (/api/... and /api/v1/...).
 */
class V1DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            V1BookSeeder::class,
            V1CharacterSeeder::class,
            V1BookCharacterSeeder::class,
            V1QuoteSeeder::class,
        ]);
    }
}
