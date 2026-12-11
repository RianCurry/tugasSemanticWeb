<?php

namespace App\Http\Controllers\Search;

use App\Http\Controllers\Controller;
use App\Http\Requests\SearchCitizenRequest;
use App\Services\Search\SearchService;
use Illuminate\Http\JsonResponse;

class CitizenSearchController extends Controller
{
    public function __invoke(SearchCitizenRequest $request, SearchService $search): JsonResponse
    {
        $this->authorize('search-citizens');

        $result = $search->search(
            $request->validated(),
            $request->user(),
            (int) $request->integer('per_page', (int) config('pao.search.per_page', 15)),
            (int) $request->integer('page', 1),
        );

        return response()->json([
            'success' => true,
            'message' => 'Search completed',
            'data' => [
                'match_status' => $result['status']->apiValue(),
                'semantic' => [
                    'status' => $result['semantic_status'],
                ],
                'criteria_count' => $result['criteria_count'],
                'candidates' => $result['candidates'],
            ],
            'meta' => [
                'total' => $result['total'],
                'per_page' => $result['per_page'],
                'current_page' => $result['current_page'],
                'last_page' => $result['last_page'],
            ],
        ]);
    }
}
