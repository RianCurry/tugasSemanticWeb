<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\System\HealthCheckService;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class StatusController extends Controller
{
    public function show(HealthCheckService $health): View
    {
        Gate::authorize('view-system-status');

        return view('status.show', ['health' => $health->report()]);
    }
}
