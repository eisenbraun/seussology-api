<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Quote;
use App\Support\Sandbox;
use DateTimeImmutable;
use Illuminate\Support\Facades\File;
use Illuminate\Testing\TestResponse;
use Symfony\Component\Uid\Ulid;

class SandboxTest extends ApiTestCase
{
    private static bool $templateReset = false;

    private string $dir;

    protected function setUp(): void
    {
        parent::setUp();

        $this->dir = storage_path('framework/testing/sandbox');
        config(['sandbox.path' => $this->dir]);

        // Rebuild the template once per run (seed data may have changed), keep it across tests.
        if (! self::$templateReset) {
            File::deleteDirectory($this->dir);
            self::$templateReset = true;
        }

        foreach (glob($this->dir.'/*.sqlite') ?: [] as $file) {
            if (basename($file) !== 'template.sqlite') {
                unlink($file);
            }
        }
    }

    private function createSandbox(): string
    {
        return $this->postJson('/api/v2/sandbox')->assertCreated()->json('data.token');
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function inSandbox(string $token, string $method, string $path, array $data = []): TestResponse
    {
        return $this->json($method, "/api/v2/{$path}", $data, [Sandbox::HEADER => $token]);
    }

    public function test_create_returns_a_ulid_token_that_expires_in_24_hours(): void
    {
        $data = $this->postJson('/api/v2/sandbox')
            ->assertCreated()
            ->assertJsonPath('status', 201)
            ->json('data');

        $this->assertTrue(Ulid::isValid($data['token']));
        $this->assertEqualsWithDelta(now()->addHours(24)->timestamp, strtotime($data['expires_at']), 5);
    }

    public function test_writes_require_a_sandbox_token(): void
    {
        $this->postJson('/api/v2/books', ['title' => 'Nope'])
            ->assertForbidden()
            ->assertJsonPath('status', 403)
            ->assertJsonPath('message', fn (string $message) => str_contains($message, 'POST /api/v2/sandbox'));

        $this->deleteJson('/api/v2/books/1')->assertForbidden();
        $this->getJson('/api/v2/sandbox')->assertForbidden();
        $this->assertSame(43, Book::count());
    }

    public function test_invalid_and_expired_tokens_are_rejected(): void
    {
        $this->getJson('/api/v2/books', [Sandbox::HEADER => 'not-a-token'])
            ->assertUnauthorized()
            ->assertJsonPath('status', 401);

        $this->createSandbox(); // ensures the template exists
        $expired = (string) new Ulid(Ulid::generate(new DateTimeImmutable('-25 hours')));
        copy(app(Sandbox::class)->templatePath(), "{$this->dir}/{$expired}.sqlite");

        $this->getJson('/api/v2/books', [Sandbox::HEADER => $expired])->assertUnauthorized();
    }

    public function test_sandbox_writes_persist_and_never_touch_the_main_database(): void
    {
        $token = $this->createSandbox();

        $created = $this->inSandbox($token, 'POST', 'books', [
            'title' => 'The Sandbox Book',
            'year_published' => 2026,
            'description' => 'Written during a test.',
            'book_cover' => 'https://example.com/cover.jpg',
        ])->assertCreated()->assertJsonPath('status', 201)->json('data');

        $this->assertSame('Sandbox Book', $created['title_sort']);

        $this->inSandbox($token, 'GET', "books/{$created['id']}")->assertOk()->assertJsonPath('data.title', 'The Sandbox Book');
        $this->inSandbox($token, 'PATCH', "books/{$created['id']}", ['title' => 'Renamed'])
            ->assertOk()
            ->assertJsonPath('data.title', 'Renamed')
            ->assertJsonPath('data.title_sort', 'Sandbox Book');

        $this->getJson("/api/v2/books/{$created['id']}")->assertNotFound();
        $this->assertSame(43, Book::count());
        $this->assertNull(Book::where('title', 'Renamed')->first());
    }

    public function test_put_replaces_a_book(): void
    {
        $token = $this->createSandbox();

        $this->inSandbox($token, 'PUT', 'books/1', ['title' => 'Only a title'])
            ->assertUnprocessable()
            ->assertJsonStructure(['errors' => ['year_published', 'description']]);

        $this->inSandbox($token, 'PUT', 'books/1', [
            'title' => 'A Brand New Title',
            'year_published' => 1937,
            'description' => 'Replaced.',
        ])->assertOk()->assertJsonPath('data.title_sort', 'Brand New Title');
    }

    public function test_quotes_follow_their_story_book(): void
    {
        $token = $this->createSandbox();

        $quote = $this->inSandbox($token, 'POST', 'quotes', ['text' => 'A new Zax line.', 'story_id' => 23])
            ->assertCreated()
            ->assertJsonPath('data.story.id', 23)
            ->assertJsonPath('data.book.id', 20)
            ->json('data');

        $this->inSandbox($token, 'PATCH', "quotes/{$quote['id']}", ['story_id' => 1])
            ->assertOk()
            ->assertJsonPath('data.book.id', 1);

        $this->inSandbox($token, 'PATCH', 'stories/23', ['book_id' => 1])->assertOk()->assertJsonPath('data.book.id', 1);
        $books = collect($this->inSandbox($token, 'GET', 'stories/23/quotes')->json('data'))->pluck('book.id')->unique()->all();
        $this->assertSame([1], $books);
    }

    public function test_deleting_a_book_removes_its_stories_and_quotes(): void
    {
        $token = $this->createSandbox();
        $quoteCount = count($this->inSandbox($token, 'GET', 'quotes')->json('data'));
        $bookQuotes = Quote::where('book_id', 20)->count();

        $this->inSandbox($token, 'DELETE', 'books/20')
            ->assertOk()
            ->assertExactJson(['status' => 200, 'data' => ['id' => 20, 'deleted' => true]]);

        $this->inSandbox($token, 'GET', 'books/20')->assertNotFound();
        $this->inSandbox($token, 'GET', 'stories/23')->assertNotFound();
        $this->assertCount($quoteCount - $bookQuotes, $this->inSandbox($token, 'GET', 'quotes')->json('data'));

        $this->getJson('/api/v2/books/20')->assertOk();
    }

    public function test_characters_link_to_books(): void
    {
        $token = $this->createSandbox();

        $character = $this->inSandbox($token, 'POST', 'characters', [
            'name' => 'Test Character',
            'description' => 'Appears in two books.',
            'book_ids' => [1, 2],
        ])->assertCreated()->json('data');

        $this->assertCount(2, $this->inSandbox($token, 'GET', "characters/{$character['id']}/books")->json('data'));

        $this->inSandbox($token, 'PATCH', "characters/{$character['id']}", ['book_ids' => [3]])->assertOk();
        $this->assertSame([3], collect($this->inSandbox($token, 'GET', "characters/{$character['id']}/books")->json('data'))->pluck('id')->all());

        $this->inSandbox($token, 'POST', 'characters', ['name' => 'X', 'description' => 'Y', 'book_ids' => [9999]])
            ->assertUnprocessable()
            ->assertJsonStructure(['errors' => ['book_ids.0']]);
    }

    public function test_characters_link_to_stories_and_their_books(): void
    {
        $token = $this->createSandbox();

        $character = $this->inSandbox($token, 'POST', 'characters', [
            'name' => 'Test Character',
            'description' => 'Appears in two stories.',
            'story_ids' => [22, 13],
        ])->assertCreated()->json('data');

        $stories = $this->inSandbox($token, 'GET', "characters/{$character['id']}/stories")->json('data');
        $this->assertEqualsCanonicalizing([13, 22], array_column($stories, 'id'));
        $books = $this->inSandbox($token, 'GET', "characters/{$character['id']}/books")->json('data');
        $this->assertEqualsCanonicalizing([10, 20], array_column($books, 'id'));

        // Deleting a story removes its character links.
        $this->inSandbox($token, 'DELETE', 'stories/22')->assertOk();
        $this->assertSame([13], array_column($this->inSandbox($token, 'GET', "characters/{$character['id']}/stories")->json('data'), 'id'));

        $this->inSandbox($token, 'POST', 'characters', ['name' => 'X', 'description' => 'Y', 'story_ids' => [9999]])
            ->assertUnprocessable()
            ->assertJsonStructure(['errors' => ['story_ids.0']]);

        $this->getJson("/api/v2/characters/{$character['id']}")->assertNotFound();
    }

    public function test_validation_errors_use_the_api_envelope(): void
    {
        $token = $this->createSandbox();

        $this->inSandbox($token, 'POST', 'books', [])
            ->assertUnprocessable()
            ->assertJsonPath('status', 422)
            ->assertJsonStructure(['message', 'errors' => ['title', 'year_published', 'description']]);

        $this->inSandbox($token, 'POST', 'stories', ['title' => 'T', 'description' => 'D', 'book_id' => 9999])
            ->assertUnprocessable()
            ->assertJsonStructure(['errors' => ['book_id']]);
    }

    public function test_missing_records_return_404_inside_a_sandbox(): void
    {
        $token = $this->createSandbox();

        $this->inSandbox($token, 'PATCH', 'books/9999', ['title' => 'X'])->assertNotFound();
        $this->inSandbox($token, 'DELETE', 'quotes/9999')->assertNotFound();
    }

    public function test_sandbox_reads_bypass_the_shared_cache(): void
    {
        $this->app['env'] = 'production';
        $token = $this->createSandbox();

        $this->getJson('/api/v2/books/1')->assertOk(); // primes the shared cache
        $this->inSandbox($token, 'PATCH', 'books/1', ['title' => 'Sandbox Title'])->assertOk();

        $this->inSandbox($token, 'GET', 'books/1')->assertJsonPath('data.title', 'Sandbox Title');
        $this->getJson('/api/v2/books/1')->assertJsonPath('data.title', 'And to Think That I Saw It on Mulberry Street');
    }

    public function test_show_and_delete_a_sandbox(): void
    {
        $token = $this->createSandbox();

        $this->inSandbox($token, 'GET', 'sandbox')->assertOk()->assertJsonPath('data.token', $token);
        $this->inSandbox($token, 'DELETE', 'sandbox')->assertOk()->assertJsonPath('data.deleted', true);
        $this->inSandbox($token, 'GET', 'books')->assertUnauthorized();
    }

    public function test_row_and_sandbox_limits(): void
    {
        config(['sandbox.max_rows_per_table' => 43, 'sandbox.max_sandboxes' => 1]);
        $token = $this->createSandbox();

        $this->inSandbox($token, 'POST', 'books', ['title' => 'T', 'year_published' => 2000, 'description' => 'D'])
            ->assertForbidden()
            ->assertJsonPath('message', fn (string $m) => str_contains($m, 'at most 43 books'));

        $this->postJson('/api/v2/sandbox')->assertStatus(503)->assertJsonPath('status', 503);
    }

    public function test_prune_removes_only_expired_sandboxes(): void
    {
        $active = $this->createSandbox();
        $expired = (string) new Ulid(Ulid::generate(new DateTimeImmutable('-25 hours')));
        copy(app(Sandbox::class)->templatePath(), "{$this->dir}/{$expired}.sqlite");

        $this->artisan('sandbox:prune')->assertSuccessful();

        $this->assertFileExists("{$this->dir}/{$active}.sqlite");
        $this->assertFileDoesNotExist("{$this->dir}/{$expired}.sqlite");
        $this->assertFileExists("{$this->dir}/template.sqlite");
    }
}
