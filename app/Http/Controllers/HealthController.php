<?php

namespace App\Http\Controllers;

use App\Services\System\HealthCheckService;
use Illuminate\Http\JsonResponse;

class HealthController extends Controller
{
    public function __invoke(HealthCheckService $health): JsonResponse
    {
        $report = $health->report();

        return response()->json(
            $report,
            $report['status'] === 'ok' ? 200 : 503,
        );
    }
}
