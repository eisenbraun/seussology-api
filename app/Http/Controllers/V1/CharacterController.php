<?php

namespace App\Http\Controllers\V1;

use App\Models\V1\Character;
use App\Support\ApiCache;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;

class CharacterController
{
    public function index(): JsonResponse
    {
        return response()->json(ApiCache::remember('v1.characters', fn (): Collection => Character::all()));
    }

    public function show(int $id): JsonResponse
    {
        return response()->json(ApiCache::remember("v1.characters.{$id}", fn (): Character => Character::findOrFail($id)));
    }

    public function books(int $id): JsonResponse
    {
        return response()->json(ApiCache::remember("v1.characters.{$id}.books", fn (): Collection => Character::findOrFail($id)->books));
    }
}
