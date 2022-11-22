<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\CharacterController;
use App\Http\Controllers\QuoteController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Route::middleware('auth:api')->get('/user', function (Request $request) {
//     return $request->user();
// });

Route::get('/books', [BookController::class, 'index']);
Route::get('/books/{id}', [BookController::class, 'show']);
Route::get('/books/{id}/characters', [BookController::class, 'characters']);
Route::get('/books/{id}/quotes', [BookController::class, 'quotes']);

Route::get('/characters', [CharacterController::class, 'index']);
Route::get('/characters/{id}', [CharacterController::class, 'show']);
Route::get('/characters/{id}/books', [CharacterController::class, 'books']);

Route::get('/quotes', [QuoteController::class, 'index']);
Route::get('/qotd', [QuoteController::class, 'qotd']);
Route::get('/quotes/quiz', [QuoteController::class, 'quiz']);
Route::get('/quotes/{id}', [QuoteController::class, 'show']);
Route::get('/quotes/random/{limit}', [QuoteController::class, 'random']);
