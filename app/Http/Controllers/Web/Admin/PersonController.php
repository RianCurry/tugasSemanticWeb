<?php

namespace App\Http\Controllers\Web\Admin;

use App\Exceptions\DomainRuleException;
use App\Exceptions\SemanticUnavailableException;
use App\Http\Controllers\Controller;
use App\Http\Requests\StorePersonRequest;
use App\Http\Requests\UpdatePersonRequest;
use App\Models\AdministrativeRegion;
use App\Models\Person;
use App\Services\Audit\AuditService;
use App\Services\Citizen\CitizenService;
use App\Services\Semantic\SemanticSyncService;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class PersonController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Person::class);

        $q = trim((string) $request->query('q', ''));
        $persons = Person::query()
            ->withCount(['identities', 'familyMemberships', 'documentSubjects'])
            ->when($q !== '', function ($query) use ($q): void {
                $query->where('full_name', 'ilike', '%'.$q.'%');
            })
            ->orderBy('full_name')
            ->paginate(25)
            ->withQueryString();

        return view('admin.persons.index', [
            'persons' => $persons,
            'q' => $q,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Person::class);

        return view('admin.persons.create', [
            'person' => new Person,
            'regions' => $this->regions(),
        ]);
    }

    public function store(StorePersonRequest $request, CitizenService $citizens, SemanticSyncService $semantic, AuditService $audit): RedirectResponse
    {
        $validated = $request->validated();
        $identity = $this->identityPayload($validated);

        try {
            $person = $citizens->create($validated, $identity);
        } catch (DomainRuleException $exception) {
            return back()->withInput()->withErrors(['identity_number' => $exception->getMessage()]);
        }

        $audit->recordPersonManagement($request->user(), 'created', $person->person_reference);
        $message = 'Data penduduk berhasil ditambahkan.';
        $message .= $this->syncMessage($semantic, 'create', $person);

        return redirect()->route('admin.persons.show', $person)->with('status', $message);
    }

    public function show(Person $person, CitizenService $citizens): View
    {
        $this->authorize('view', $person);

        $person->loadCount(['identities', 'familyMemberships', 'relationships', 'relatedToRelationships', 'documentSubjects']);
        $blockers = $citizens->deleteBlockers($person);

        return view('admin.persons.show', [
            'person' => $person,
            'profile' => $citizens->profile($person),
            'deleteBlocked' => $blockers['blocked'],
            'deleteReasons' => $blockers['reasons'],
        ]);
    }

    public function edit(Person $person): View
    {
        $this->authorize('update', $person);

        $person->load('identities');

        return view('admin.persons.edit', [
            'person' => $person,
            'regions' => $this->regions(),
            'identity' => $person->identities->sortByDesc('id')->first(),
        ]);
    }

    public function update(UpdatePersonRequest $request, Person $person, CitizenService $citizens, SemanticSyncService $semantic, AuditService $audit): RedirectResponse
    {
        $validated = $request->validated();
        $identity = $this->identityPayload($validated);

        try {
            $person = $citizens->update($person, $validated, $identity);
        } catch (DomainRuleException $exception) {
            return back()->withInput()->withErrors(['identity_number' => $exception->getMessage()]);
        }

        $audit->recordPersonManagement($request->user(), 'updated', $person->person_reference);
        $message = 'Data penduduk berhasil diperbarui.';
        $message .= $this->syncMessage($semantic, 'update', $person);

        return redirect()->route('admin.persons.show', $person)->with('status', $message);
    }

    public function destroy(Request $request, Person $person, CitizenService $citizens, SemanticSyncService $semantic, AuditService $audit): RedirectResponse
    {
        $this->authorize('delete', $person);

        $blockers = $citizens->deleteBlockers($person);
        if ($blockers['blocked']) {
            return redirect()->route('admin.persons.show', $person)
                ->withErrors(['delete' => 'Data tidak dapat dihapus karena: '.implode(', ', $blockers['reasons']).'. Hapus/lepaskan relasi terkait terlebih dahulu agar integritas data tetap terjaga.']);
        }

        $reference = $person->person_reference;
        $personId = $person->id;

        try {
            $person->delete();
        } catch (QueryException $exception) {
            Log::warning('admin.persons.delete_failed', [
                'person_id' => $personId,
                'person_reference' => $reference,
                'sql_state' => $exception->getCode(),
            ]);

            return redirect()->route('admin.persons.show', $person)
                ->withErrors(['delete' => 'Data tidak dapat dihapus karena masih terhubung dengan data lain.']);
        }

        $audit->recordPersonManagement($request->user(), 'deleted', $reference);
        $message = 'Data penduduk berhasil dihapus.';
        $message .= $this->syncMessage($semantic, 'delete', null, $reference);

        return redirect()->route('admin.persons.index')->with('status', $message);
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array{identity_type?: string, identity_number: string, valid_from?: mixed, valid_until?: mixed}|null
     */
    private function identityPayload(array $validated): ?array
    {
        $number = trim((string) ($validated['identity_number'] ?? ''));
        if ($number === '') {
            return null;
        }

        return [
            'identity_type' => (string) ($validated['identity_type'] ?? 'NIK'),
            'identity_number' => $number,
            'valid_from' => $validated['identity_valid_from'] ?? null,
            'valid_until' => $validated['identity_valid_until'] ?? null,
        ];
    }

    private function regions()
    {
        return AdministrativeRegion::query()->orderBy('region_name')->get(['id', 'region_name', 'region_type']);
    }

    private function syncMessage(SemanticSyncService $semantic, string $action, ?Person $person, ?string $reference = null): string
    {
        try {
            if ($action === 'delete') {
                $semantic->deletePerson((string) $reference);
            } elseif ($person !== null) {
                $semantic->syncPerson($person);
            } else {
                $semantic->publish();
            }

            return ' Sinkronisasi RDF/Fuseki berhasil.';
        } catch (SemanticUnavailableException $exception) {
            Log::warning('admin.persons.semantic_sync_failed', [
                'action' => $action,
                'person_id' => $person?->id,
                'person_reference' => $reference ?? $person?->person_reference,
                'error' => $exception->getMessage(),
            ]);

            return ' Data operasional tersimpan, tetapi sinkronisasi RDF/Fuseki gagal dan perlu dijalankan ulang.';
        }
    }
}
