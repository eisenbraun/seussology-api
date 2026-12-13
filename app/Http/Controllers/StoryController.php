<?php

namespace App\Http\Controllers;

use App\Http\Resources\QuoteResource;
use App\Http\Resources\StoryResource;
use App\Models\Story;
use App\Support\ApiCache;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Collection;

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
}
