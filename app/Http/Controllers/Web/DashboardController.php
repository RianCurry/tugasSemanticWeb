<?php

namespace App\Http\Controllers\Web;

use App\Enums\MatchStatus;
use App\Http\Controllers\Controller;
use App\Models\DataSource;
use App\Models\Document;
use App\Models\Family;
use App\Models\Person;
use App\Models\SearchAuditLog;
use App\Services\System\HealthCheckService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request, HealthCheckService $health): View
    {
        $user = $request->user();

        if (! Gate::allows('access-admin')) {
            return view('dashboard-user', [
                'user' => $user,
            ]);
        }

        $counts = [
            'persons' => Person::query()->count(),
            'families' => Family::query()->count(),
            'documents' => Document::query()->count(),
            'searches' => SearchAuditLog::query()->count(),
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

        $sources = DataSource::query()
            ->withCount('documents')
            ->orderByDesc('last_sync_at')
            ->limit(5)
            ->get();

        $recentSearches = SearchAuditLog::query()
            ->with('user:id,name')
            ->latest('searched_at')
            ->limit(5)
            ->get();

        return view('dashboard', [
            'counts' => $counts,
            'health' => $health->report(),
            'sources' => $sources,
            'recentSearches' => $recentSearches,
        ]);
    }
}
