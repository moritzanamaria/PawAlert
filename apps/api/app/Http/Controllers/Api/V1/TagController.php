<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Lookup\TagRequest;
use App\Http\Resources\TagResource;
use App\Models\Tag;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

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

    /**
     * Create a tag (admins only).
     */
    public function store(TagRequest $request): JsonResponse
    {
        Gate::authorize('create', Tag::class);

        $tag = Tag::create([
            'text_color' => '#ffffff',
            ...$request->validated(),
        ]);

        return (new TagResource($tag))->response()->setStatusCode(201);
    }

    /**
     * Update a tag (admins only).
     */
    public function update(TagRequest $request, Tag $tag): TagResource
    {
        Gate::authorize('update', $tag);

        $tag->update($request->validated());

        return new TagResource($tag);
    }

    /**
     * Delete a tag (admins only).
     */
    public function destroy(Tag $tag): Response
    {
        Gate::authorize('delete', $tag);

        $tag->delete();

        return response()->noContent();
    }
}
