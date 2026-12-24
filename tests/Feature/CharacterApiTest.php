<?php

namespace Tests\Feature;

use App\Models\Character;
use Database\Seeders\BookCharacterSeeder;
use Illuminate\Support\Facades\DB;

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

    public function test_every_character_is_listed_once_and_appears_in_a_story(): void
    {
        $names = Character::pluck('name');
        $this->assertSame($names->count(), $names->unique()->count());
        $this->assertSame(0, Character::doesntHave('stories')->count());
    }

    public function test_character_ids_are_sequential(): void
    {
        $this->assertSame(range(1, 158), Character::orderBy('id')->pluck('id')->all());
    }

    public function test_lost_stories_link_their_characters(): void
    {
        $names = fn (int $story): array => array_column($this->getOk("stories/{$story}/characters")->json('data'), 'name');

        $this->assertSame(['Horton', 'The Kwuggerbug'], $names(56));
        $this->assertSame(['Marco', 'Miss Block'], $names(57));
        $this->assertSame(['Officer Pat'], $names(58));
        $this->assertSame(['The Hoobub', 'A Grinch'], $names(59));

        $books = array_column($this->getOk('characters/'.Character::where('name', 'The Kwuggerbug')->value('id').'/books')->json('data'), 'title');
        $this->assertSame(['Horton and the Kwuggerbug and More Lost Stories'], $books);
    }

    public function test_characters_are_numbered_in_publication_order(): void
    {
        $firstYears = Character::with('books')->orderBy('id')->get()
            ->map(fn (Character $character): int => $character->books->min('year_published'));

        $this->assertSame($firstYears->sort()->values()->all(), $firstYears->all());
    }

    public function test_book_links_match_the_story_links(): void
    {
        $derived = DB::table('character_story')
            ->join('stories', 'stories.id', '=', 'character_story.story_id')
            ->select('stories.book_id', 'character_story.character_id')
            ->distinct()->orderBy('book_id')->orderBy('character_id')->get()
            ->map(fn (object $row): array => ['book_id' => $row->book_id, 'character_id' => $row->character_id])->all();

        $this->assertSame($derived, BookCharacterSeeder::rows());
        $this->assertSame(count($derived), DB::table('book_character')->count());
    }

    public function test_recurring_characters_link_to_each_story(): void
    {
        $horton = Character::where('name', 'Horton')->firstOrFail();

        $stories = $this->getOk("characters/{$horton->id}/stories")
            ->assertJsonStructure(['data' => [['id', 'title', 'description', 'book' => ['id', 'title']]]])
            ->json('data');
        $this->assertSame(['Horton Hatches the Egg', 'Horton Hears a Who!', 'Horton and the Kwuggerbug'], array_column($stories, 'title'));

        $whos = Character::where('name', 'The Whos')->firstOrFail();
        $this->assertSame([13, 17], $whos->stories->pluck('id')->all());
    }

    public function test_story_characters_are_in_publication_order(): void
    {
        $characters = $this->getOk('stories/13/characters')
            ->assertJsonStructure(['data' => [['id', 'name', 'description']]])
            ->json('data');

        $this->assertContains('Horton', array_column($characters, 'name'));
        $this->assertContains('Jo-Jo', array_column($characters, 'name'));
        $ids = array_column($characters, 'id');
        $this->assertSame(collect($ids)->sort()->values()->all(), $ids);

        $bookIds = array_column($this->getOk('books/20/characters')->json('data'), 'id');
        $this->assertSame(collect($bookIds)->sort()->values()->all(), $bookIds);
    }

    public function test_story_and_character_links_return_404_when_missing(): void
    {
        $this->assertNotFoundEnvelope('stories/9999/characters');
        $this->assertNotFoundEnvelope('characters/9999/stories');
    }
}
