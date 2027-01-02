<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\TagResource;
use App\Models\Tag;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TagController extends Controller
{
    /**
     * List all tags, sorted by name.
     */
    public function index(): AnonymousResourceCollection
    {
        // Lookup lists are short, so they are returned in full without pagination.
        return TagResource::collection(Tag::query()->orderBy('name')->get());
    }

    /**
     * Show a single tag.
     */
    public function show(Tag $tag): TagResource
    {
        return new TagResource($tag);
    }
}
