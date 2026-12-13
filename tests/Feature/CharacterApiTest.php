<?php

namespace Tests\Feature;

class CharacterApiTest extends ApiTestCase
{
    public function test_index_lists_characters(): void
    {
        $this->getOk('characters')->assertJsonStructure(['data' => [['id', 'name', 'description']]]);
    }

    public function test_show_and_books(): void
    {
        $this->getOk('characters/1')->assertJsonPath('data.id', 1);
        $this->getOk('characters/1/books')->assertJsonStructure(['data' => [['id', 'title']]]);
    }

    public function test_missing_character_returns_404_envelope(): void
    {
        $this->assertNotFoundEnvelope('characters/9999');
        $this->assertNotFoundEnvelope('characters/9999/books');
    }
}
