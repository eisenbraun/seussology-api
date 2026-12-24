<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookRequest;
use App\Http\Resources\BookResource;
use App\Http\Resources\CharacterResource;
use App\Http\Resources\QuoteResource;
use App\Http\Resources\StoryResource;
use App\Models\Book;
use App\Support\ApiCache;
use App\Support\Sandbox;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BookController extends Controller
{
    /** Query-string fields that filter /books by case-insensitive substring match. */
    private const FILTERABLE = ['title', 'title_sort', 'year_published', 'description'];

    /** Columns /books can be sorted by; prefix with "-" for descending. */
    private const SORTABLE = ['id', 'title', 'title_sort', 'year_published'];

    public function index(Request $request): JsonResponse
    {
        $request->validate([
            'sort' => ['nullable', Rule::in([...self::SORTABLE, ...array_map(fn (string $c): string => "-{$c}", self::SORTABLE)])],
        ]);

        /** @var Collection<int, Book> $books */
        $books = ApiCache::remember('books', fn (): Collection => Book::whereNotNull('book_cover')->get());

        $books = $this->filter($books, $request->only(self::FILTERABLE));

        if ($sort = $request->string('sort')->toString()) {
            $books = $this->sort($books, $sort);
        }

        return $this->respond(BookResource::collection($books->values()));
    }

    public function show(int $id): JsonResponse
    {
        $book = ApiCache::remember("books.{$id}", fn (): Book => Book::findOrFail($id));

        return $this->respond(new BookResource($book));
    }

    public function stories(int $id): JsonResponse
    {
        $stories = ApiCache::remember("books.{$id}.stories", fn (): Collection => Book::findOrFail($id)->stories);

        return $this->respond(StoryResource::collection($stories));
    }

    public function characters(int $id): JsonResponse
    {
        $characters = ApiCache::remember("books.{$id}.characters", fn (): Collection => Book::findOrFail($id)->characters);

        return $this->respond(CharacterResource::collection($characters));
    }

    public function quotes(int $id): JsonResponse
    {
        $quotes = ApiCache::remember("books.{$id}.quotes", fn (): Collection => Book::findOrFail($id)->quotes()->with('story:id,title')->get());

        return $this->respond(QuoteResource::collection($quotes));
    }

    public function random(): JsonResponse
    {
        $book = Book::whereNotNull('book_cover')->inRandomOrder()->firstOrFail();

        return $this->respond(new BookResource($book));
    }

    public function store(BookRequest $request, Sandbox $sandbox): JsonResponse
    {
        $sandbox->ensureCapacity(Book::class);

        $book = Book::create($request->bookData());

        return $this->respond(new BookResource($book->refresh()), 201);
    }

    public function update(BookRequest $request, int $id): JsonResponse
    {
        $book = Book::findOrFail($id);
        $book->update($request->bookData());

        return $this->respond(new BookResource($book->refresh()));
    }

    /**
     * Delete a book with its stories, quotes and character links.
     */
    public function destroy(int $id): JsonResponse
    {
        $book = Book::findOrFail($id);

        DB::transaction(function () use ($book): void {
            $book->quotes()->delete();
            DB::table('character_story')->whereIn('story_id', $book->stories()->select('id'))->delete();
            $book->stories()->delete();
            $book->characters()->detach();
            $book->delete();
        });

        return $this->deleted($id);
    }

    /**
     * Keep books that match every given filter.
     *
     * @param  Collection<int, Book>  $books
     * @param  array<string, mixed>  $filters
     * @return Collection<int, Book>
     */
    private function filter(Collection $books, array $filters): Collection
    {
        $filters = array_filter($filters, fn (mixed $value): bool => is_string($value) && $value !== '');

        if ($filters === []) {
            return $books;
        }

        return $books->filter(function (Book $book) use ($filters): bool {
            foreach ($filters as $field => $value) {
                if (! Str::contains((string) $book->{$field}, $value, ignoreCase: true)) {
                    return false;
                }
            }

            return true;
        });
    }

    /**
     * @param  Collection<int, Book>  $books
     * @return Collection<int, Book>
     */
    private function sort(Collection $books, string $sort): Collection
    {
        $descending = str_starts_with($sort, '-');
        $column = ltrim($sort, '-');

        return $books->sortBy($column, SORT_NATURAL | SORT_FLAG_CASE, $descending);
    }
}
