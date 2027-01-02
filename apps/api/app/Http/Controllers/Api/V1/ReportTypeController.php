<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\ReportTypeResource;
use App\Models\ReportType;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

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
}
