<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\V1\Book as V1Book;
use App\Models\V1\Quote as V1Quote;
use App\Support\Sandbox;
use Illuminate\Support\Facades\Cache;

/**
 * v1 is served from its own v1_* tables at /api/... and /api/v1/..., as plain JSON.
 */
class V1ApiTest extends ApiTestCase
{
    /** Endpoints with stable responses, served identically at both prefixes. */
    private const STABLE = [
        'books', 'books?title=horton', 'books?sort=-year_published', 'books/1', 'books/1/characters', 'books/1/quotes',
        'characters', 'characters/1', 'characters/1/books', 'quotes', 'quotes?text=stop', 'quotes/1',
    ];

    public function test_original_and_v1_paths_return_the_same_json(): void
    {
        foreach (self::STABLE as $path) {
            $original = $this->getJson("/api/{$path}")->assertOk();
            $this->getJson("/api/v1/{$path}")->assertOk()->assertExactJson($original->json());
        }
    }

    public function test_book_keeps_the_v1_shape_and_types(): void
    {
        $this->getJson('/api/books/1')->assertOk()->assertExactJson([
            'id' => 1,
            'title' => 'And to Think That I Saw It on Mulberry Street',
            'title_sort' => 'And to Think That I Saw It on Mulberry Street',
            'year_published' => '1937',
            'description' => 'Marco watches the sight and sounds of people and vehicles traveling along Mulberry Street and dreams up an elaborate story to tell to his father at the end of his walk.',
            'image' => 'https://seussology.info/images/book-covers/1.jpg',
        ]);
    }

    public function test_index_lists_v1_books_with_an_image(): void
    {
        $this->assertSame(55, V1Book::count());

        $this->getJson('/api/books')->assertOk()->assertJsonCount(41)
            ->assertJsonStructure([['id', 'title', 'title_sort', 'year_published', 'description', 'image']]);
    }

    public function test_filters_return_arrays_and_must_all_match(): void
    {
        $horton = $this->getJson('/api/books?title=HORTON')->assertOk();
        $this->assertTrue(array_is_list($horton->json()));
        $this->assertNotEmpty($horton->json());
        foreach ($horton->json() as $book) {
            $this->assertStringContainsStringIgnoringCase('horton', $book['title']);
        }

        $year = $horton->json('0.year_published');
        $both = $this->getJson("/api/books?title=horton&year_published={$year}")->json();
        $this->assertNotEmpty($both);
        $this->assertLessThanOrEqual(count($horton->json()), count($both));
        foreach ($both as $book) {
            $this->assertSame($year, $book['year_published']);
        }

        $this->getJson('/api/books?title=horton&year_published=1800')->assertOk()->assertExactJson([]);
    }

    public function test_sorting_works_in_both_directions(): void
    {
        $years = array_column($this->getJson('/api/books?sort=-year_published')->json(), 'year_published');
        $this->assertSame($years, collect($years)->sortDesc()->values()->all());
        $this->assertNotSame($years, collect($years)->sort()->values()->all());

        $titles = array_column($this->getJson('/api/books?sort=title_sort')->json(), 'title_sort');
        $this->assertSame($titles, collect($titles)->sort(SORT_NATURAL | SORT_FLAG_CASE)->values()->all());

        $this->getJson('/api/books?sort=nonsense')->assertOk()->assertJsonCount(41);
    }

    public function test_quotes_have_the_v1_shape_and_filter_from_the_start_of_the_text(): void
    {
        $this->getJson('/api/quotes/1')->assertOk()->assertExactJson([
            'id' => 1,
            'text' => 'Stop telling such outlandish tales. Stop turning minnows into whales.',
            'book' => ['id' => 1, 'title' => 'And to Think That I Saw It on Mulberry Street'],
        ]);

        $this->getJson('/api/quotes')->assertOk()->assertJsonCount(V1Quote::count());

        // v1 skipped matches at position 0.
        $matches = $this->getJson('/api/quotes?text=stop telling')->assertOk()->json();
        $this->assertTrue(array_is_list($matches));
        $this->assertContains(1, array_column($matches, 'id'));
    }

    public function test_random_quotes_are_limited(): void
    {
        $this->getJson('/api/quotes/random/3')->assertOk()->assertJsonCount(3)
            ->assertJsonStructure([['id', 'text', 'book' => ['id', 'title']]]);
        $this->getJson('/api/quotes/random/500')->assertOk()->assertJsonCount(50);
        $this->getJson('/api/quotes/random/abc')->assertNotFound();
    }

    public function test_quote_of_the_day_is_a_one_item_array(): void
    {
        $this->getJson('/api/qotd')->assertOk()->assertJsonCount(1)
            ->assertJsonStructure([['id', 'text', 'book' => ['id', 'title']]]);
    }

    public function test_quiz_offers_four_answers_including_the_right_one(): void
    {
        $quiz = $this->getJson('/api/quotes/quiz')->assertOk()->assertJsonStructure(['quote', 'answers', 'answer'])->json();

        $this->assertCount(4, $quiz['answers']);
        $this->assertCount(4, array_unique($quiz['answers']));
        $this->assertContains($quiz['answer'], $quiz['answers']);
        $this->assertTrue(V1Quote::where('text', $quiz['quote'])->exists());
    }

    public function test_characters_and_their_books(): void
    {
        $this->getJson('/api/characters/1')->assertOk()->assertJsonPath('name', 'Marco')
            ->assertJsonMissingPath('pivot');
        $this->getJson('/api/characters/1/books')->assertOk()->assertJsonPath('0.id', 1)
            ->assertJsonMissingPath('0.pivot');
        $this->getJson('/api/books/1/characters')->assertOk()->assertJsonPath('0.name', 'Marco');
    }

    public function test_missing_records_are_404(): void
    {
        foreach (['books/9999', 'books/9999/quotes', 'characters/9999', 'characters/9999/books', 'quotes/9999', 'v1/books/9999'] as $path) {
            $this->getJson("/api/{$path}")->assertNotFound()->assertJsonPath('status', 404);
        }
    }

    public function test_v1_ignores_sandbox_tokens(): void
    {
        $this->getJson('/api/books/1', [Sandbox::HEADER => 'not-a-token'])->assertOk()->assertJsonPath('id', 1);
    }

    public function test_v1_and_v2_do_not_share_cache_entries(): void
    {
        $this->app['env'] = 'production';
        Cache::flush();

        $this->getJson('/api/books')->assertOk()->assertJsonStructure([['image']]);
        $this->getJson('/api/books/1')->assertOk()->assertJsonPath('image', 'https://seussology.info/images/book-covers/1.jpg');

        $this->getJson('/api/v2/books')->assertOk()->assertJsonCount(Book::whereNotNull('book_cover')->count(), 'data')
            ->assertJsonStructure(['data' => [['book_cover']]]);
        $this->getJson('/api/v2/books/1')->assertOk()->assertJsonPath('data.title', Book::find(1)->title);
    }
}
