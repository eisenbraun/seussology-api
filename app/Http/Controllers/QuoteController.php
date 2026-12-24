<?php

namespace App\Http\Controllers;

use App\Http\Requests\QuoteRequest;
use App\Http\Resources\QuoteResource;
use App\Models\Book;
use App\Models\Quote;
use App\Models\Story;
use App\Support\ApiCache;
use App\Support\Sandbox;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class QuoteController extends Controller
{
    /** Upper bound for /quotes/random/{limit}. */
    public const RANDOM_MAX = 50;

    /** Relations embedded in every quote response. */
    private const WITH = ['book:id,title', 'story:id,title'];

    public function index(Request $request): JsonResponse
    {
        $quotes = $this->allQuotes();

        $text = $request->string('text')->toString();
        if ($text !== '') {
            $quotes = $quotes->filter(fn (Quote $quote): bool => Str::contains($quote->text, $text, ignoreCase: true));
        }

        return $this->respond(QuoteResource::collection($quotes->values()));
    }

    public function show(int $id): JsonResponse
    {
        $quote = ApiCache::remember("quotes.{$id}", fn (): Quote => Quote::with(self::WITH)->findOrFail($id));

        return $this->respond(new QuoteResource($quote));
    }

    public function random(int $limit): JsonResponse
    {
        Validator::make(['limit' => $limit], ['limit' => ['integer', 'between:1,'.self::RANDOM_MAX]])->validate();

        $quotes = $this->allQuotes()->shuffle()->take($limit)->values();

        return $this->respond(QuoteResource::collection($quotes));
    }

    public function qotd(): JsonResponse
    {
        $key = 'qotd.'.now()->toDateString();
        $quote = ApiCache::remember($key, fn (): Quote => Quote::with(self::WITH)->inRandomOrder()->firstOrFail(), now()->endOfDay());

        return $this->respond(new QuoteResource($quote));
    }

    public function quiz(): JsonResponse
    {
        $quote = Quote::with('book:id,title')->inRandomOrder()->firstOrFail();

        $answers = Book::whereKeyNot($quote->book_id)
            ->inRandomOrder()
            ->limit(3)
            ->pluck('title')
            ->push($quote->book->title)
            ->shuffle()
            ->values();

        return $this->respond([
            'quote' => $quote->text,
            'answers' => $answers,
            'answer' => $quote->book->title,
        ]);
    }

    public function store(QuoteRequest $request, Sandbox $sandbox): JsonResponse
    {
        $sandbox->ensureCapacity(Quote::class);

        $quote = Quote::create($this->withBook($request->validated()));

        return $this->respond(new QuoteResource($quote->refresh()->load(self::WITH)), 201);
    }

    public function update(QuoteRequest $request, int $id): JsonResponse
    {
        $quote = Quote::findOrFail($id);
        $quote->update($this->withBook($request->validated()));

        return $this->respond(new QuoteResource($quote->refresh()->load(self::WITH)));
    }

    public function destroy(int $id): JsonResponse
    {
        Quote::findOrFail($id)->delete();

        return $this->deleted($id);
    }

    /**
     * A quote's book_id always follows its story.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function withBook(array $data): array
    {
        if (isset($data['story_id'])) {
            $data['book_id'] = Story::findOrFail($data['story_id'])->book_id;
        }

        return $data;
    }

    /**
     * @return Collection<int, Quote>
     */
    private function allQuotes(): Collection
    {
        return ApiCache::remember('quotes', fn (): Collection => Quote::with(self::WITH)->get());
    }
}
