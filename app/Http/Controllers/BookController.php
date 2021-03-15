<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
class BookController extends Controller
{
    public function index () {
        return response()->json(Book::all('id', 'title', 'image'), 200);
    }

    public function show ($id) {
        return response()->json(Book::find($id), 200);
    }

    public function characters ($id) {
        return response()->json(Book::find($id)->characters, 200);
    }

    public function quotes ($id) {
        return response()->json(Book::find($id)->quotes, 200);
    }
}
