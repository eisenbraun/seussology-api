<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Character;

class CharacterController extends Controller
{
    public function index () {
        return response()->json(Character::all(), 200);
    }

    public function show ($id) {
        return response()->json(Character::find($id), 200);
    }

    public function books ($id) {
        return response()->json(Character::find($id)->books, 200);
    }
}
