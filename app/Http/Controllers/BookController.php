<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
class BookController extends Controller
{
    private function sort ($collection, $request) {
        $sort = $request->input('sort');
        
        if (substr($sort, 0, 1) === '-') {
            $column = substr($sort, 1);
            if (in_array($column, $this->columns)) {
                $collection = $collection->sortByDesc()->values()->all();
            } 
        } else if (in_array($sort, $this->columns)) {
           $collection = $collection->sortBy($sort)->values()->all();
        }

        return $collection;
    }

    public function index (Request $request) {
        $books = cache()->rememberForever("books", fn () => Book::whereNotNull('image')->get());

        if ($request->hasAny(['title', 'title_sort', 'year_published', 'description', 'image'])) {
            $inputs = $request->all();
            $books = $books->filter(function ($book) use ($inputs) {
                $pass = false;
                foreach ($inputs as $key => $value) {
                  if (strpos(strtolower($book[$key]), strtolower($value)) !== false) {
                      $pass = true;
                  }
                }
                return $pass;
            });
        }

        if ($request->input('sort')) {
            $books = $this->sort($books, $request);
        }

        return response()->json($books, 200);
    }

    public function show ($id) {
        $book = cache()->rememberForever("books.{$id}", fn() => Book::findOrFail($id));
        return response()->json($book, 200);
    }

    public function characters ($id) {
        $characters = cache()->rememberForever("books.{$id}.characters", fn() => Book::findOrFail($id)->characters);
        return response()->json($characters, 200);
    }

    public function quotes ($id) {
        $quotes = cache()->rememberForever("books.{$id}.quotes", fn() => Book::findOrFail($id)->quotes);
        return response()->json($quotes, 200);
    }
}
