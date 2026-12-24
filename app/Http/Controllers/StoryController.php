<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoryRequest;
use App\Http\Resources\CharacterResource;
use App\Http\Resources\QuoteResource;
use App\Http\Resources\StoryResource;
use App\Models\Story;
use App\Support\ApiCache;
use App\Support\Sandbox;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class StoryController extends Controller
{
    public function index(): JsonResponse
    {
        $stories = ApiCache::remember('stories', fn (): Collection => Story::with('book:id,title')->get());

        return $this->respond(StoryResource::collection($stories));
    }

    public function show(int $id): JsonResponse
    {
        $story = ApiCache::remember("stories.{$id}", fn (): Story => Story::with('book:id,title')->findOrFail($id));

        return $this->respond(new StoryResource($story));
    }

    public function quotes(int $id): JsonResponse
    {
        $quotes = ApiCache::remember("stories.{$id}.quotes", fn (): Collection => Story::findOrFail($id)->quotes()->with('book:id,title')->get());

        return $this->respond(QuoteResource::collection($quotes));
    }

    public function characters(int $id): JsonResponse
    {
        $characters = ApiCache::remember("stories.{$id}.characters", fn (): Collection => Story::findOrFail($id)->characters);

        return $this->respond(CharacterResource::collection($characters));
    }

    public function store(StoryRequest $request, Sandbox $sandbox): JsonResponse
    {
        $sandbox->ensureCapacity(Story::class);

        $story = Story::create($request->validated());

        return $this->respond(new StoryResource($story->refresh()->load('book:id,title')), 201);
    }

    /**
     * Update a story. Moving it to another book moves its quotes too, and links
     * its characters to the new book.
     */
    public function update(StoryRequest $request, int $id): JsonResponse
    {
        $story = Story::findOrFail($id);

        DB::transaction(function () use ($story, $request): void {
            $story->update($request->validated());

            if ($story->wasChanged('book_id')) {
                $story->quotes()->update(['book_id' => $story->book_id]);
                $story->book->characters()->syncWithoutDetaching($story->characters()->pluck('characters.id'));
            }
        });

        return $this->respond(new StoryResource($story->refresh()->load('book:id,title')));
    }

    /**
     * Delete a story with its quotes and character links.
     */
    public function destroy(int $id): JsonResponse
    {
        $story = Story::findOrFail($id);

        DB::transaction(function () use ($story): void {
            $story->quotes()->delete();
            $story->characters()->detach();
            $story->delete();
        });

        return $this->deleted($id);
    }
}
