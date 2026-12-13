<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\CharacterController;
use App\Http\Controllers\QuoteController;
use App\Http\Controllers\StoryController;
use Illuminate\Support\Facades\Route;

/*
| API routes. All paths are prefixed with /api/v2 (see bootstrap/app.php).
*/

Route::controller(BookController::class)->prefix('books')->group(function () {
    Route::get('/', 'index');
    Route::get('/{id}', 'show')->whereNumber('id');
    Route::get('/{id}/stories', 'stories')->whereNumber('id');
    Route::get('/{id}/characters', 'characters')->whereNumber('id');
    Route::get('/{id}/quotes', 'quotes')->whereNumber('id');
});

Route::controller(StoryController::class)->prefix('stories')->group(function () {
    Route::get('/', 'index');
    Route::get('/{id}', 'show')->whereNumber('id');
    Route::get('/{id}/quotes', 'quotes')->whereNumber('id');
});

Route::controller(CharacterController::class)->prefix('characters')->group(function () {
    Route::get('/', 'index');
    Route::get('/{id}', 'show')->whereNumber('id');
    Route::get('/{id}/books', 'books')->whereNumber('id');
});

Route::get('/qotd', [QuoteController::class, 'qotd']);

Route::controller(QuoteController::class)->prefix('quotes')->group(function () {
    Route::get('/', 'index');
    Route::get('/quiz', 'quiz');
    Route::get('/random/{limit}', 'random')->whereNumber('limit');
    Route::get('/{id}', 'show')->whereNumber('id');
});
