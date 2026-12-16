<?php

namespace App\Http\Controllers\V1;

use App\Models\V1\Book;
use App\Support\ApiCache;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * v1 books: plain JSON (no envelope), with v1's fields.
 */
class BookController
{
    /** Query-string fields that filter /books by case-insensitive substring match. */
    private const FILTERABLE = ['title', 'title_sort', 'year_published', 'description', 'image'];

    /** Columns /books can be sorted by; prefix with "-" for descending. Others are ignored. */
    private const SORTABLE = ['id', 'title', 'title_sort', 'year_published', 'description', 'image'];

    public function index(Request $request): JsonResponse
    {
        /** @var Collection<int, Book> $books */
        $books = ApiCache::remember('v1.books', fn (): Collection => Book::whereNotNull('image')->get());

        // Every given filter must match.
        foreach ($request->only(self::FILTERABLE) as $field => $value) {
            $needle = mb_strtolower((string) $value);
            $books = $books->filter(fn (Book $book): bool => str_contains(mb_strtolower((string) $book->{$field}), $needle));
        }

        $sort = (string) $request->input('sort', '');
        $column = ltrim($sort, '-');

        if (in_array($column, self::SORTABLE, true)) {
            $books = $books->sortBy($column, SORT_NATURAL | SORT_FLAG_CASE, str_starts_with($sort, '-'));
        }

        return response()->json($books->values());
    }

    public function show(int $id): JsonResponse
    {
        return response()->json(ApiCache::remember("v1.books.{$id}", fn (): Book => Book::findOrFail($id)));
    }

    public function characters(int $id): JsonResponse
    {
        return response()->json(ApiCache::remember("v1.books.{$id}.characters", fn (): Collection => Book::findOrFail($id)->characters));
    }

    public function quotes(int $id): JsonResponse
    {
        return response()->json(ApiCache::remember("v1.books.{$id}.quotes", fn (): Collection => Book::findOrFail($id)->quotes));
    }
}
