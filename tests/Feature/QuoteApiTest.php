<?php

namespace Tests\Feature;

use App\Http\Controllers\QuoteController;
use App\Models\Quote;

class QuoteApiTest extends ApiTestCase
{
    public function test_index_lists_quotes_with_book_summary(): void
    {
        $this->getOk('quotes')
            ->assertJsonCount(Quote::count(), 'data')
            ->assertJsonStructure(['data' => [['id', 'text', 'book' => ['id', 'title'], 'story' => ['id', 'title']]]]);
    }

    public function test_every_quote_story_belongs_to_the_quote_book(): void
    {
        $mismatched = Quote::with('story')->get()->filter(fn (Quote $quote): bool => $quote->story->book_id !== $quote->book_id);

        $this->assertCount(0, $mismatched);
    }

    public function test_index_filter_matches_text_at_start_of_quote(): void
    {
        // v1 dropped matches at position 0 because strpos() returned 0.
        $quotes = collect($this->getOk('quotes?text=stop telling')->json('data'));

        $this->assertCount(1, $quotes);
        $this->assertStringStartsWith('Stop telling', $quotes->first()['text']);
    }

    public function test_show_returns_a_quote(): void
    {
        $this->getOk('quotes/1')
            ->assertJsonPath('data.id', 1)
            ->assertJsonPath('data.book.id', 1)
            ->assertJsonPath('data.story.id', 1);
    }

    public function test_show_returns_404_envelope_for_missing_quote(): void
    {
        $this->assertNotFoundEnvelope('quotes/9999');
    }

    public function test_random_returns_requested_number_of_distinct_quotes(): void
    {
        $ids = collect($this->getOk('quotes/random/5')->json('data'))->pluck('id');

        $this->assertCount(5, $ids);
        $this->assertCount(5, $ids->unique());
    }

    public function test_random_rejects_out_of_range_limits(): void
    {
        $this->getJson('/api/v2/quotes/random/0')->assertUnprocessable()->assertJsonPath('status', 422);
        $this->getJson('/api/v2/quotes/random/'.(QuoteController::RANDOM_MAX + 1))->assertUnprocessable();
        $this->assertNotFoundEnvelope('quotes/random/abc');
    }

    public function test_qotd_returns_one_quote(): void
    {
        $this->getOk('qotd')->assertJsonStructure(['data' => ['id', 'text', 'book' => ['id', 'title']]]);
    }

    public function test_quiz_has_four_unique_answers_including_the_correct_one(): void
    {
        $data = $this->getOk('quotes/quiz')->json('data');

        $this->assertCount(4, $data['answers']);
        $this->assertCount(4, array_unique($data['answers']));
        $this->assertContains($data['answer'], $data['answers']);

        $quote = Quote::with('book')->where('text', $data['quote'])->firstOrFail();
        $this->assertSame($quote->book->title, $data['answer']);
    }
}
