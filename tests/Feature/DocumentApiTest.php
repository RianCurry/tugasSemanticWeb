<?php

namespace Tests\Feature;

use App\Enums\RoleName;
use App\Models\DataSource;
use App\Models\Document;
use App\Models\DocumentStatus;
use App\Models\DocumentType;
use App\Models\Person;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\ReferenceDataSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class DocumentApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([RoleSeeder::class, ReferenceDataSeeder::class]);
    }

    public function test_guest_cannot_access_documents(): void
    {
        $document = $this->documentFixture();

        $this->getJson('/api/v1/documents/'.$document->document_reference)->assertUnauthorized();
        $this->getJson('/api/v1/documents/'.$document->document_reference.'/history')->assertUnauthorized();
    }

    public function test_inactive_user_cannot_access_documents(): void
    {
        $document = $this->documentFixture();
        $user = $this->userWithRole(RoleName::User);
        $user->forceFill(['account_status' => 'suspended'])->save();
        Sanctum::actingAs($user);

        $this->getJson('/api/v1/documents/'.$document->document_reference)->assertForbidden();
        $this->getJson('/api/v1/documents/'.$document->document_reference.'/history')->assertForbidden();
    }

    public function test_admin_can_view_document_information_without_sensitive_number(): void
    {
        $document = $this->documentFixture();
        $person = $document->subjects()->firstOrFail()->person;

        Sanctum::actingAs($this->userWithRole(RoleName::Admin));

        $response = $this->getJson('/api/v1/documents/'.$document->document_reference)
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.document_reference', $document->document_reference)
            ->assertJsonPath('data.classification.code', 'KTP_EL')
            ->assertJsonPath('data.classification.category', 'IDENTITY')
            ->assertJsonPath('data.status.code', 'VALID')
            ->assertJsonPath('data.provenance.source.name', 'DUKCAPIL_SIMULASI')
            ->assertJsonPath('data.subjects.0.person_reference', $person->person_reference)
            ->assertJsonPath('data.subjects.0.subject_role', 'OWNER');

        $this->assertStringNotContainsString('encrypted-secret-number', $response->getContent());
        $this->assertStringNotContainsString('document_number', $response->getContent());
        $this->assertArrayNotHasKey('document_number_encrypted', $response->json('data'));
    }

    public function test_non_admin_user_cannot_view_document(): void
    {
        $document = $this->documentFixture();
        Sanctum::actingAs($this->userWithRole(RoleName::User));

        $this->getJson('/api/v1/documents/'.$document->document_reference)->assertForbidden();
        $this->getJson('/api/v1/documents/'.$document->document_reference.'/history')->assertForbidden();
    }

    public function test_document_can_be_resolved_by_numeric_id_and_alias_route(): void
    {
        $document = $this->documentFixture();

        Sanctum::actingAs($this->userWithRole(RoleName::Admin));

        $this->getJson('/api/documents/'.$document->id)
            ->assertOk()
            ->assertJsonPath('data.document_reference', $document->document_reference);
    }

    public function test_history_returns_ordered_status_assertions_with_provenance(): void
    {
        $document = $this->documentFixture();

        $pending = DocumentStatus::query()->where('code', 'PENDING')->firstOrFail();

        $document->statusHistory()->create([
            'status_id' => $pending->id,
            'data_source_id' => DataSource::query()->value('id'),
            'valid_from' => now(),
            'recorded_at' => now()->addMinute(),
            'status_note' => 'Verifikasi lanjutan',
        ]);

        Sanctum::actingAs($this->userWithRole(RoleName::Admin));

        $this->getJson('/api/v1/documents/'.$document->document_reference.'/history')
            ->assertOk()
            ->assertJsonPath('data.document_reference', $document->document_reference)
            ->assertJsonPath('data.total', 2)
            ->assertJsonPath('data.history.0.status.code', 'PENDING')
            ->assertJsonPath('data.history.0.source', 'DUKCAPIL_SIMULASI')
            ->assertJsonPath('data.history.0.status_note', 'Verifikasi lanjutan')
            ->assertJsonPath('data.history.1.status.code', 'VALID');
    }

    public function test_unknown_document_returns_not_found(): void
    {
        Sanctum::actingAs($this->userWithRole(RoleName::Admin));

        $this->getJson('/api/v1/documents/00000000-0000-4000-8000-000000000000')
            ->assertNotFound();

        $this->getJson('/api/v1/documents/not-a-reference')->assertNotFound();
    }

    private function userWithRole(RoleName $roleName): User
    {
        $role = Role::query()->where('name', $roleName->value)->firstOrFail();

        $user = User::factory()->create();
        $user->roles()->attach($role);

        return $user;
    }

    private function documentFixture(): Document
    {
        $type = DocumentType::query()->where('code', 'KTP_EL')->firstOrFail();
        $valid = DocumentStatus::query()->where('code', 'VALID')->firstOrFail();
        $source = DataSource::query()->where('source_name', 'DUKCAPIL_SIMULASI')->firstOrFail();

        $person = Person::factory()->create();

        $document = Document::factory()->create([
            'document_type_id' => $type->id,
            'data_source_id' => $source->id,
            'document_number_encrypted' => 'encrypted-secret-number',
        ]);

        $document->subjects()->create([
            'person_id' => $person->id,
            'subject_role' => 'OWNER',
        ]);

        $document->statusHistory()->create([
            'status_id' => $valid->id,
            'data_source_id' => $source->id,
            'valid_from' => now()->subDay(),
            'recorded_at' => now()->subDay(),
        ]);

        return $document->fresh();
    }
}
