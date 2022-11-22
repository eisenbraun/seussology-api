<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Quote;
use App\Models\Book;

class QuoteController extends Controller
{
    private function merge ($quote) {
        $book = $quote->book;
        return [
            "id" => $quote->id,
            "text" => $quote->text,
            "book" => [
                "id" => $book->id,
                "title" => $book->title
            ]
        ];
    }

    public function index (Request $request) {
        $quotes = cache()->rememberForever('quotes', fn () => Quote::all()->map(fn ($quote) => $this->merge($quote)));

        if ($request->has('text')) {
            $inputs = $request->all();
            $quotes = $quotes->filter(function ($quote) use ($inputs) {
                foreach ($inputs as $key => $value) {
                    return strpos(strtolower($quote[$key]), strtolower($value));
                }
            })->all();
        } 

        return response()->json($quotes, 200);
    }

    public function show ($id) {
        $quote = cache()->rememberForever("quotes.{$id}", fn() => $this->merge(Quote::findOrFail($id)));
        return response()->json($quote, 200);
    }

    public function random ($limit) {
        $quotes = cache()->rememberForever('quotes', fn() => Quote::all()->map(fn ($quote) => $this->merge($quote)))->shuffle()->slice(0, $limit);        
        return response()->json($quotes, 200);
    }

    public function qotd () {
        $quote = cache()->remember('qotd', now()->endOfDay(), fn () => Quote::all()->map(fn ($quote) => $this->merge($quote))->shuffle()->slice(0, 1));
        return response()->json($quote, 200);
    }

    public function quiz () {
        $quote = Quote::all()->map(fn ($quote) => $this->merge($quote))->shuffle()->slice(0, 1)[0];
        $book = $quote['book'];

        $books = Book::where('id', '!=', $book['id'])->get()->shuffle()->slice(0,3);

        $answers = [$book['title']];
        
        foreach ($books as $book) {
            array_push($answers, $book['title']);
        }
        
        shuffle($answers);

        return response()->json([
            "quote" => $quote['text'],
            "answers" => $answers,
            "answer" => $quote['book']['title']
        ]);

    }
}
