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
}
