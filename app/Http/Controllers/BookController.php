<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
class BookController extends Controller
{
    private function filter ($request) {
        $inputs = $request->all();
        $filter = [];

        foreach ($inputs as $key => $value) {
            array_push($filter, [$key, '=', $value]);
        }

        return $filter;
    }

    public function index (Request $request) {
        // if ($request->isMethod('get')) {
        //     $books = Book::where($this->filter($request))->select('id', 'title', 'image')->get();
        //     return response()->json($books, 200);
        // }
        return response()->json(Book::whereNotNull('image')->select('id', 'title', 'image')->get(), 200);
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
