<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\DataSource;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class SourceController extends Controller
{
    public function index(): View
    {
        Gate::authorize('manage-sources');

        $sources = DataSource::query()
            ->withCount(['documents', 'statusHistory', 'syncLogs'])
            ->with(['syncLogs' => fn ($query) => $query->latest('started_at')->limit(1)])
            ->orderBy('source_name')
            ->paginate(20);

        return view('sources.index', ['sources' => $sources]);
    }
}
