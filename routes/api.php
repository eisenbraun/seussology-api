<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\CharacterController;
use App\Http\Controllers\QuoteController;
use App\Http\Controllers\SandboxController;
use App\Http\Controllers\StoryController;
use Illuminate\Support\Facades\Route;

/*
| API routes. All paths are prefixed with /api/v2 (see bootstrap/app.php).
| Requests with an X-Sandbox-Token header run against that sandbox's private
| database; write routes require one. Documented in public/openapi.yaml.
*/

/*
| Read
*/

Route::controller(BookController::class)->prefix('books')->group(function () {
    Route::get('/', 'index');
    Route::get('/random', 'random');
    Route::get('/{id}', 'show')->whereNumber('id');
    Route::get('/{id}/stories', 'stories')->whereNumber('id');
    Route::get('/{id}/characters', 'characters')->whereNumber('id');
    Route::get('/{id}/quotes', 'quotes')->whereNumber('id');
});

Route::controller(StoryController::class)->prefix('stories')->group(function () {
    Route::get('/', 'index');
    Route::get('/{id}', 'show')->whereNumber('id');
    Route::get('/{id}/characters', 'characters')->whereNumber('id');
    Route::get('/{id}/quotes', 'quotes')->whereNumber('id');
});

Route::controller(CharacterController::class)->prefix('characters')->group(function () {
    Route::get('/', 'index');
    Route::get('/{id}', 'show')->whereNumber('id');
    Route::get('/{id}/books', 'books')->whereNumber('id');
    Route::get('/{id}/stories', 'stories')->whereNumber('id');
});

Route::get('/qotd', [QuoteController::class, 'qotd']);

Route::controller(QuoteController::class)->prefix('quotes')->group(function () {
    Route::get('/', 'index');
    Route::get('/quiz', 'quiz');
    Route::get('/random/{limit}', 'random')->whereNumber('limit');
    Route::get('/{id}', 'show')->whereNumber('id');
});

/*
| Sandbox
*/

Route::post('/sandbox', [SandboxController::class, 'store'])->middleware('throttle:sandbox-create');

Route::middleware('sandbox.required')->controller(SandboxController::class)->group(function () {
    Route::get('/sandbox', 'show');
    Route::delete('/sandbox', 'destroy');
});

/*
| Write (sandbox only)
*/

Route::middleware(['sandbox.required', 'throttle:sandbox-writes'])->group(function () {
    foreach ([
        'books' => BookController::class,
        'stories' => StoryController::class,
        'characters' => CharacterController::class,
        'quotes' => QuoteController::class,
    ] as $resource => $controller) {
        Route::controller($controller)->prefix($resource)->group(function () {
            Route::post('/', 'store');
            Route::match(['put', 'patch'], '/{id}', 'update')->whereNumber('id');
            Route::delete('/{id}', 'destroy')->whereNumber('id');
        });
    }
});
