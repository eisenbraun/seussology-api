<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Story;

class StoryApiTest extends ApiTestCase
{
    public function test_every_book_has_a_matching_story(): void
    {
        $this->assertSame(Book::count(), Story::count());

        Story::with('book')->get()->each(function (Story $story) {
            $this->assertNotNull($story->book);
            $this->assertSame($story->book->title, $story->title);
        });
    }

    public function test_index_lists_stories_with_book_summary(): void
    {
        $this->getOk('stories')
            ->assertJsonCount(Story::count(), 'data')
            ->assertJsonStructure(['data' => [['id', 'title', 'description', 'book' => ['id', 'title']]]]);
    }

    public function test_show_returns_a_story(): void
    {
        $this->getOk('stories/4')
            ->assertJsonPath('data.title', 'Horton Hatches the Egg')
            ->assertJsonPath('data.book.id', 4);
    }

    public function test_show_returns_404_envelope_for_missing_story(): void
    {
        $this->assertNotFoundEnvelope('stories/9999');
    }
}
