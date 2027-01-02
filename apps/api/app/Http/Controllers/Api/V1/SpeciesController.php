<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\SpeciesResource;
use App\Models\Species;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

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
}
