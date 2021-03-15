<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Quote;

class QuoteController extends Controller
{
    public function index () {
        return response()->json(Quote::all(), 200);
    }

    public function show ($id) {
        return response()->json(Quote::find($id), 200);
    }

    public function random ($limit) {
        $quotes = Quote::join('books', 'books.id', '=', 'quotes.book_id')->select('quotes.*', 'books.title')->get()->toArray();
        shuffle($quotes);

        return response()->json(array_slice($quotes, 0, $limit), 200);
    }
}
