<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\SearchCitizenRequest;
use App\Services\Search\SearchService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        return view('search.index', [
            'publicMode' => $user === null || ! $user->isAdmin(),
            'canUseIdentityNumber' => $user !== null && $user->isAdmin(),
        ]);
    }

    public function perform(SearchCitizenRequest $request, SearchService $search): View
    {
        $user = $request->user();
        $publicMode = $user === null || ! $user->isAdmin();

        $result = $search->search(
            $request->validated(),
            $user,
            (int) config('pao.search.max_per_page', 50),
            1,
            $publicMode,
        );

        return view('search.results', [
            'result' => $result,
            'publicMode' => $publicMode,
        ]);
    }
}
