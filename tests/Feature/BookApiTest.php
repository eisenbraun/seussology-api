<?php

namespace Tests\Feature;

use App\Models\Book;
use Illuminate\Support\Str;

class BookApiTest extends ApiTestCase
{
    public function test_index_lists_only_books_with_covers(): void
    {
        $response = $this->getOk('books');

        $expected = Book::whereNotNull('book_cover')->count();
        $response->assertJsonCount($expected, 'data')
            ->assertJsonStructure(['data' => [['id', 'title', 'title_sort', 'year_published', 'description', 'book_cover']]]);

        $this->assertStringStartsWith('https://', $response->json('data.0.book_cover'));
    }

    public function test_random_returns_one_book_with_a_cover(): void
    {
        Book::whereKeyNot(5)->update(['book_cover' => null]);

        $this->getOk('books/random')
            ->assertJsonPath('data.id', 5)
            ->assertJsonStructure(['data' => ['id', 'title', 'title_sort', 'year_published', 'description', 'book_cover']]);
    }

    public function test_index_hides_books_without_a_cover(): void
    {
        Book::whereKey(1)->update(['book_cover' => null]);

        $ids = collect($this->getOk('books')->json('data'))->pluck('id');

        $this->assertNotContains(1, $ids);
        $this->assertCount(Book::whereNotNull('book_cover')->count(), $ids);
    }

    public function test_index_filters_case_insensitively(): void
    {
        $titles = collect($this->getOk('books?title=HORTON')->json('data'))->pluck('title');

        $this->assertNotEmpty($titles);
        $titles->each(fn (string $title) => $this->assertStringContainsStringIgnoringCase('horton', $title));
    }

    public function test_index_combines_filters(): void
    {
        $books = $this->getOk('books?title=horton&year_published=1940')->json('data');

        $this->assertCount(1, $books);
        $this->assertSame('Horton Hatches the Egg', $books[0]['title']);
    }

    public function test_books_are_numbered_sequentially(): void
    {
        $this->assertSame(range(1, 43), Book::orderBy('id')->pluck('id')->all());
    }

    public function test_collections_with_covers_are_listed(): void
    {
        $titles = collect($this->getOk('books?title=and other stories')->json('data'))->pluck('title')->sort()->values()->all();

        $this->assertSame([
            'I Can Lick 30 Tigers Today! and Other Stories',
            'The Sneetches and Other Stories',
            'Yertle the Turtle and Other Stories',
        ], $titles);
    }

    public function test_covers_are_title_named_v2_images_that_exist(): void
    {
        $books = Book::whereNotNull('book_cover')->get();
        $this->assertNotEmpty($books);

        foreach ($books as $book) {
            $path = parse_url($book->book_cover, PHP_URL_PATH);
            $file = basename($path);

            $this->assertSame('/images/book-covers/v2/', dirname($path).'/', $book->title);
            $this->assertSame(Str::slug(str_replace("'", '', $book->title)), pathinfo($file, PATHINFO_FILENAME), $book->title);
            $this->assertContains(pathinfo($file, PATHINFO_EXTENSION), ['jpg', 'webp', 'avif'], $book->title);
            $this->assertFileExists(public_path("images/book-covers/v2/{$file}"));
            $this->assertFileExists(public_path("images/book-covers/v2/large/{$file}"));
        }
    }

    public function test_book_quotes_include_their_story(): void
    {
        $this->getOk('books/20/quotes')->assertJsonStructure(['data' => [['id', 'text', 'story' => ['id', 'title']]]]);
    }

    public function test_index_sorts_ascending_and_descending(): void
    {
        $asc = collect($this->getOk('books?sort=year_published')->json('data'))->pluck('year_published');
        $desc = collect($this->getOk('books?sort=-year_published')->json('data'))->pluck('year_published');

        $this->assertSame($asc->sort()->values()->all(), $asc->all());
        $this->assertSame($desc->sortDesc()->values()->all(), $desc->all());
    }

    public function test_index_rejects_unknown_sort_column(): void
    {
        $this->getJson('/api/v2/books?sort=nope')
            ->assertUnprocessable()
            ->assertJsonPath('status', 422)
            ->assertJsonStructure(['message', 'errors' => ['sort']]);
    }

    public function test_show_returns_a_book(): void
    {
        $this->getOk('books/1')
            ->assertJsonPath('data.id', 1)
            ->assertJsonPath('data.title', 'And to Think That I Saw It on Mulberry Street');
    }

    public function test_show_returns_404_envelope_for_missing_book(): void
    {
        $this->assertNotFoundEnvelope('books/9999');
    }

    public function test_book_stories(): void
    {
        $this->getOk('books/1/stories')
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.title', 'And to Think That I Saw It on Mulberry Street');
    }

    public function test_book_characters(): void
    {
        $this->getOk('books/1/characters')
            ->assertJsonStructure(['data' => [['id', 'name', 'description']]]);
    }

    public function test_book_quotes(): void
    {
        $response = $this->getOk('books/1/quotes');

        $this->assertSame(Book::find(1)->quotes()->count(), count($response->json('data')));
        $response->assertJsonStructure(['data' => [['id', 'text']]]);
    }

    public function test_nested_routes_return_404_for_missing_book(): void
    {
        foreach (['stories', 'characters', 'quotes'] as $relation) {
            $this->assertNotFoundEnvelope("books/9999/{$relation}");
        }
    }
}
