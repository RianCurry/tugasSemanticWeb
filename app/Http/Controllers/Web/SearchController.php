<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\SearchCitizenRequest;
use App\Services\Search\SearchService;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function index(): View
    {
        $this->authorize('search-citizens');

        return view('search.index');
    }

    public function perform(SearchCitizenRequest $request, SearchService $search): View
    {
        $this->authorize('search-citizens');

        $result = $search->search(
            $request->validated(),
            $request->user(),
            (int) config('pao.search.max_per_page', 50),
            1,
        );

        return view('search.results', ['result' => $result]);
    }
}
