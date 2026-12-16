<?php

use App\Http\Controllers\V1\BookController;
use App\Http\Controllers\V1\CharacterController;
use App\Http\Controllers\V1\QuoteController;
use Illuminate\Support\Facades\Route;

/*
| v1 API routes (read-only). Registered twice in bootstrap/app.php: under /api
| (the original paths) and under /api/v1. They don't use the "api" middleware
| group, so v2's sandbox and throttles never apply to them.
*/

Route::controller(BookController::class)->prefix('books')->name('books.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/{id}', 'show')->whereNumber('id')->name('show');
    Route::get('/{id}/characters', 'characters')->whereNumber('id')->name('characters');
    Route::get('/{id}/quotes', 'quotes')->whereNumber('id')->name('quotes');
});

Route::controller(CharacterController::class)->prefix('characters')->name('characters.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/{id}', 'show')->whereNumber('id')->name('show');
    Route::get('/{id}/books', 'books')->whereNumber('id')->name('books');
});

Route::controller(QuoteController::class)->group(function () {
    Route::get('/quotes', 'index')->name('quotes.index');
    Route::get('/qotd', 'qotd')->name('qotd');
    Route::get('/quotes/quiz', 'quiz')->name('quotes.quiz');
    Route::get('/quotes/{id}', 'show')->whereNumber('id')->name('quotes.show');
    Route::get('/quotes/random/{limit}', 'random')->whereNumber('limit')->name('quotes.random');
});
