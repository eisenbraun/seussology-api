<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Story;

class StoryApiTest extends ApiTestCase
{
    public function test_books_are_published_editions_and_hold_all_stories(): void
    {
        $this->assertSame(43, Book::count());
        $this->assertSame(59, Story::count());

        $this->assertSame(0, Story::doesntHave('book')->count());
        $this->assertSame(0, Book::doesntHave('stories')->count());
    }

    public function test_collections_contain_their_stories(): void
    {
        $sneetches = Book::where('title', 'The Sneetches and Other Stories')->sole();
        $bippolo = Book::where('title', 'The Bippolo Seed and Other Lost Stories')->sole();

        $this->assertSame(20, $sneetches->id);
        $this->assertSame(
            ['The Sneetches', 'The Zax', 'Too Many Daves', 'What Was I Scared Of?'],
            $sneetches->stories()->orderBy('id')->pluck('title')->all(),
        );
        $this->assertSame(42, $bippolo->id);
        $this->assertSame(7, $bippolo->stories()->count());
        $this->assertTrue($bippolo->stories()->where('title', 'The Bippolo Seed')->exists());

        $kwuggerbug = Book::where('title', 'Horton and the Kwuggerbug and More Lost Stories')->sole();
        $this->assertSame(43, $kwuggerbug->id);
        $this->assertSame(
            ['Horton and the Kwuggerbug', 'Marco Comes Late', 'How Officer Pat Saved the Whole Town', 'The Hoobub and the Grinch'],
            $kwuggerbug->stories()->orderBy('id')->pluck('title')->all(),
        );
    }

    public function test_index_lists_stories_with_book_summary(): void
    {
        $this->getOk('stories')
            ->assertJsonCount(Story::count(), 'data')
            ->assertJsonStructure(['data' => [['id', 'title', 'description', 'book' => ['id', 'title']]]]);
    }

    public function test_show_returns_a_story_with_its_book(): void
    {
        $this->getOk('stories/23')
            ->assertJsonPath('data.title', 'The Zax')
            ->assertJsonPath('data.book.title', 'The Sneetches and Other Stories');
    }

    public function test_show_returns_404_envelope_for_missing_story(): void
    {
        $this->assertNotFoundEnvelope('stories/9999');
    }

    public function test_story_quotes(): void
    {
        $story = Story::has('quotes')->where('book_id', 42)->firstOrFail();

        $quotes = $this->getOk("stories/{$story->id}/quotes")
            ->assertJsonCount($story->quotes()->count(), 'data')
            ->assertJsonStructure(['data' => [['id', 'text', 'book' => ['id', 'title']]]])
            ->json('data');

        $this->assertSame(42, $quotes[0]['book']['id']);
    }

    public function test_story_quotes_returns_404_envelope_for_missing_story(): void
    {
        $this->assertNotFoundEnvelope('stories/9999/quotes');
    }
}
