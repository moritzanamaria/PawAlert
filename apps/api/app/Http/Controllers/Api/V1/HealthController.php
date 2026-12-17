<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class HealthController extends Controller
{
    /**
     * Simple liveness check used by Docker, CI and uptime monitoring.
     */
    public function __invoke(): JsonResponse
    {
        return response()->json([
            'status' => 'ok',
            'service' => 'pawalert-api',
            'version' => 'v1',
            'time' => now()->toIso8601String(),
        ]);
    }
}
