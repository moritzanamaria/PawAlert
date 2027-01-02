<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Lookup\SpeciesRequest;
use App\Http\Resources\SpeciesResource;
use App\Models\Species;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class SpeciesController extends Controller
{
    /**
     * List all species, sorted by name.
     */
    public function index(): AnonymousResourceCollection
    {
        // Lookup lists are short, so they are returned in full without pagination.
        return SpeciesResource::collection(Species::query()->orderBy('name')->get());
    }

    /**
     * Show a single species.
     */
    public function show(Species $species): SpeciesResource
    {
        return new SpeciesResource($species);
    }

    /**
     * Create a species (admins only).
     */
    public function store(SpeciesRequest $request): JsonResponse
    {
        Gate::authorize('create', Species::class);

        $species = Species::create($request->validated());

        return (new SpeciesResource($species))->response()->setStatusCode(201);
    }

    /**
     * Update a species (admins only).
     */
    public function update(SpeciesRequest $request, Species $species): SpeciesResource
    {
        Gate::authorize('update', $species);

        $species->update($request->validated());

        return new SpeciesResource($species);
    }

    /**
     * Delete a species (admins only).
     */
    public function destroy(Species $species): Response
    {
        Gate::authorize('delete', $species);

        $species->delete();

        return response()->noContent();
    }
}
