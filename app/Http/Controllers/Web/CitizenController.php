<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Services\Citizen\CitizenService;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CitizenController extends Controller
{
    public function show(string $reference, CitizenService $citizens): View
    {
        Gate::authorize('access-admin');

        $person = $citizens->findByReference($reference);

        abort_if($person === null, 404);

        $person->load([
            'documentSubjects.document.type',
            'documentSubjects.document.latestStatus.status',
            'documentSubjects.document.dataSource',
        ]);

        /** @var Collection<int, Document> $documents */
        $documents = $person->documentSubjects
            ->pluck('document')
            ->filter()
            ->unique('id')
            ->values();

        return view('citizens.show', [
            'profile' => $citizens->profile($person),
            'documents' => $documents,
        ]);
    }
}
