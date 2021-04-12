<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Quote;

class QuoteController extends Controller
{
    private function filter ($request) {
        $inputs = $request->all();
        $filter = [];

        foreach ($inputs as $key => $value) {
            array_push($filter, [$key, 'like', "%{$value}%"]);
        }

        return $filter;
    }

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
        if ($request->isMethod('get')) {
            $quotes = Quote::where($this->filter($request))->get()->map(function ($quote) {
                return $this->merge($quote);
            });
            
            return response()->json($quotes, 200);
        } else {
            $quotes = cache()->rememberForever('quotes', fn () => Quote::all()->map(function ($quote) {
                    return $this->merge($quote);
            }));
            return response()->json($quotes, 200);
        }
    }

    public function show ($id) {
        return response()->json($this->merge(Quote::find($id)), 200);
    }

    public function random ($limit) {
        $quotes = Quote::all()->shuffle()->slice(0, $limit)->map(function ($quote) {
            return $this->merge($quote);
        });
        
        return response()->json($quotes, 200);
    }
}
