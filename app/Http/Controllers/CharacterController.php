<?php

namespace App\Http\Controllers;

use App\Http\Requests\CharacterRequest;
use App\Http\Resources\BookResource;
use App\Http\Resources\CharacterResource;
use App\Models\Character;
use App\Support\ApiCache;
use App\Support\Sandbox;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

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

    public function store(CharacterRequest $request, Sandbox $sandbox): JsonResponse
    {
        $sandbox->ensureCapacity(Character::class);

        $character = DB::transaction(function () use ($request): Character {
            $character = Character::create($request->safe()->except('book_ids'));

            if ($request->has('book_ids')) {
                $character->books()->sync($request->validated('book_ids'));
            }

            return $character;
        });

        return $this->respond(new CharacterResource($character->refresh()), 201);
    }

    public function update(CharacterRequest $request, int $id): JsonResponse
    {
        $character = Character::findOrFail($id);

        DB::transaction(function () use ($character, $request): void {
            $character->update($request->safe()->except('book_ids'));

            if ($request->has('book_ids')) {
                $character->books()->sync($request->validated('book_ids'));
            }
        });

        return $this->respond(new CharacterResource($character->refresh()));
    }

    /**
     * Delete a character and its book links.
     */
    public function destroy(int $id): JsonResponse
    {
        $character = Character::findOrFail($id);

        DB::transaction(function () use ($character): void {
            $character->books()->detach();
            $character->delete();
        });

        return $this->deleted($id);
    }
}
