<?php

namespace App\Http\Controllers\Web\Admin;

use App\Enums\MatchStatus;
use App\Http\Controllers\Controller;
use App\Models\SearchAuditLog;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    public function index(): View
    {
        Gate::authorize('view-audit-logs');

        $logs = SearchAuditLog::query()
            ->with('user:id,name,email')
            ->latest('searched_at')
            ->paginate(25);

        $summary = [
            'total' => SearchAuditLog::query()->count(),
            'found' => SearchAuditLog::query()
                ->whereIn('search_result', [MatchStatus::Exact->value, MatchStatus::Strong->value])
                ->count(),
            'ambiguous' => SearchAuditLog::query()
                ->where('search_result', MatchStatus::Ambiguous->value)
                ->count(),
            'no_match' => SearchAuditLog::query()
                ->where('search_result', MatchStatus::NoMatch->value)
                ->count(),
        ];

        return view('admin.audit-logs', [
            'logs' => $logs,
            'summary' => $summary,
        ]);
    }
}
