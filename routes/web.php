<?php

use Illuminate\Support\Facades\Route;

/*
| Frontend pages. Each view is a shell: its data is loaded in the browser from
| /api/v2 by the Alpine components in resources/js/components.
*/

Route::view('/', 'home')->name('home');
Route::view('/books', 'books.index')->name('books.index');
Route::get('/books/{id}', fn (int $id) => view('books.show', ['id' => $id]))->whereNumber('id')->name('books.show');
Route::get('/stories/{id}', fn (int $id) => view('stories.show', ['id' => $id]))->whereNumber('id')->name('stories.show');
Route::view('/docs', 'docs')->name('docs');
Route::view('/v1', 'v1.home')->name('v1.home');
