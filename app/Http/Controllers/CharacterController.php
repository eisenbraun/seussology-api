<?php

namespace App\Http\Controllers;

use App\Http\Requests\CharacterRequest;
use App\Http\Resources\BookResource;
use App\Http\Resources\CharacterResource;
use App\Http\Resources\StoryResource;
use App\Models\Character;
use App\Models\Story;
use App\Support\ApiCache;
use App\Support\Sandbox;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class CharacterController extends Controller
{
    public function index(): JsonResponse
    {
        $characters = ApiCache::remember('characters', fn (): Collection => Character::orderBy('id')->get());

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

    public function stories(int $id): JsonResponse
    {
        $stories = ApiCache::remember("characters.{$id}.stories", fn (): Collection => Character::findOrFail($id)->stories()->with('book:id,title')->get());

        return $this->respond(StoryResource::collection($stories));
    }

    public function store(CharacterRequest $request, Sandbox $sandbox): JsonResponse
    {
        $sandbox->ensureCapacity(Character::class);

        $character = DB::transaction(function () use ($request): Character {
            $character = Character::create($request->safe()->except(['book_ids', 'story_ids']));
            $this->syncLinks($character, $request);

            return $character;
        });

        return $this->respond(new CharacterResource($character->refresh()), 201);
    }

    public function update(CharacterRequest $request, int $id): JsonResponse
    {
        $character = Character::findOrFail($id);

        DB::transaction(function () use ($character, $request): void {
            $character->update($request->safe()->except(['book_ids', 'story_ids']));
            $this->syncLinks($character, $request);
        });

        return $this->respond(new CharacterResource($character->refresh()));
    }

    /**
     * Delete a character and its book and story links.
     */
    public function destroy(int $id): JsonResponse
    {
        $character = Character::findOrFail($id);

        DB::transaction(function () use ($character): void {
            $character->books()->detach();
            $character->stories()->detach();
            $character->delete();
        });

        return $this->deleted($id);
    }

    /**
     * Replace the character's book and/or story links. A character is always in
     * the books of the stories it appears in, so story links add their books.
     */
    private function syncLinks(Character $character, CharacterRequest $request): void
    {
        if ($request->has('book_ids')) {
            $character->books()->sync($request->validated('book_ids'));
        }

        if ($request->has('story_ids')) {
            $character->stories()->sync($request->validated('story_ids'));
            $character->books()->syncWithoutDetaching(
                Story::whereIn('id', $request->validated('story_ids'))->pluck('book_id')->unique()
            );
        }
    }
}
