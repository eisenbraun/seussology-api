<?php

namespace App\Http\Controllers;

use App\Http\Resources\BookResource;
use App\Http\Resources\CharacterResource;
use App\Models\Character;
use App\Support\ApiCache;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Collection;

class CharacterController extends Controller
{
    public function index(): JsonResponse
    {
        $characters = ApiCache::remember('characters', fn (): Collection => Character::all());

        return $this->respond(CharacterResource::collection($characters));
    }

    public function show(int $id): JsonResponse
    {
        $character = ApiCache::remember("characters.{$id}", fn (): Character => Character::findOrFail($id));

        return $this->respond(new CharacterResource($character));
    }

    public function books(int $id): JsonResponse
    {
        $books = ApiCache::remember("characters.{$id}.books", fn (): Collection => Character::findOrFail($id)->books);

        return $this->respond(BookResource::collection($books));
    }
}
