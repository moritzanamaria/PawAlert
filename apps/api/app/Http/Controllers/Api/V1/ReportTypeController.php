<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Lookup\ReportTypeRequest;
use App\Http\Resources\ReportTypeResource;
use App\Models\ReportType;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class ReportTypeController extends Controller
{
    /**
     * List all report types, sorted by name.
     */
    public function index(): AnonymousResourceCollection
    {
        // Lookup lists are short, so they are returned in full without pagination.
        return ReportTypeResource::collection(ReportType::query()->orderBy('name')->get());
    }

    /**
     * Show a single report type.
     */
    public function show(ReportType $reportType): ReportTypeResource
    {
        return new ReportTypeResource($reportType);
    }

    /**
     * Create a report type (admins only).
     */
    public function store(ReportTypeRequest $request): JsonResponse
    {
        Gate::authorize('create', ReportType::class);

        $reportType = ReportType::create($request->validated());

        return (new ReportTypeResource($reportType))->response()->setStatusCode(201);
    }

    /**
     * Update a report type (admins only).
     */
    public function update(ReportTypeRequest $request, ReportType $reportType): ReportTypeResource
    {
        Gate::authorize('update', $reportType);

        $reportType->update($request->validated());

        return new ReportTypeResource($reportType);
    }

    /**
     * Delete a report type (admins only).
     */
    public function destroy(ReportType $reportType): Response
    {
        Gate::authorize('delete', $reportType);

        $reportType->delete();

        return response()->noContent();
    }
}
