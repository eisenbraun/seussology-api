<?php

namespace App\Http\Controllers\V1;

use App\Models\V1\Book;
use App\Models\V1\Quote;
use App\Support\ApiCache;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

/**
 * v1 quotes: { id, text, book: { id, title } }.
 */
class QuoteController
{
    /** Upper bound for /quotes/random/{limit}. */
    private const MAX_RANDOM = 50;

    public function index(Request $request): JsonResponse
    {
        $quotes = $this->all();

        if ($request->filled('text')) {
            $needle = mb_strtolower($request->string('text')->toString());
            $quotes = $quotes->filter(fn (array $quote): bool => str_contains(mb_strtolower($quote['text']), $needle));
        }

        return response()->json($quotes->values());
    }

    public function show(int $id): JsonResponse
    {
        return response()->json(ApiCache::remember("v1.quotes.{$id}", fn (): array => $this->format(Quote::with('book')->findOrFail($id))));
    }

    public function random(int $limit): JsonResponse
    {
        $limit = max(1, min($limit, self::MAX_RANDOM));

        return response()->json($this->all()->shuffle()->take($limit)->values());
    }

    /**
     * A one-item array, as v1 has always returned; the same quote all day.
     */
    public function qotd(): JsonResponse
    {
        return response()->json(ApiCache::remember('v1.qotd', fn (): array => $this->all()->shuffle()->take(1)->values()->all(), now()->endOfDay()));
    }

    public function quiz(): JsonResponse
    {
        $quote = $this->all()->random();
        $title = $quote['book']['title'];

        $answers = Book::where('id', '!=', $quote['book']['id'])
            ->where('title', '!=', $title)
            ->inRandomOrder()
            ->limit(3)
            ->pluck('title')
            ->push($title)
            ->shuffle()
            ->values();

        return response()->json([
            'quote' => $quote['text'],
            'answers' => $answers,
            'answer' => $title,
        ]);
    }

    /**
     * @return Collection<int, array{id: int, text: string, book: array{id: int, title: string}}>
     */
    private function all(): Collection
    {
        return collect(ApiCache::remember('v1.quotes', fn (): array => Quote::with('book')->get()->map(fn (Quote $quote): array => $this->format($quote))->all()));
    }

    /**
     * @return array{id: int, text: string, book: array{id: int, title: string}}
     */
    private function format(Quote $quote): array
    {
        return [
            'id' => $quote->id,
            'text' => $quote->text,
            'book' => [
                'id' => $quote->book->id,
                'title' => $quote->book->title,
            ],
        ];
    }
}
