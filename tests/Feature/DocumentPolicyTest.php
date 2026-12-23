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

class DocumentPolicyTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([RoleSeeder::class, ReferenceDataSeeder::class]);
    }

    public function test_only_admin_can_view_documents_via_api(): void
    {
        $document = $this->documentFixture();

        Sanctum::actingAs($this->userWithRole(RoleName::Admin));
        $this->getJson('/api/v1/documents/'.$document->document_reference)->assertOk();
        $this->getJson('/api/v1/documents/'.$document->document_reference.'/history')->assertOk();

        Sanctum::actingAs($this->userWithRole(RoleName::User));
        $this->getJson('/api/v1/documents/'.$document->document_reference)->assertForbidden();
        $this->getJson('/api/v1/documents/'.$document->document_reference.'/history')->assertForbidden();
    }

    public function test_guest_cannot_view_documents(): void
    {
        $document = $this->documentFixture();

        $this->getJson('/api/v1/documents/'.$document->document_reference)->assertUnauthorized();
    }

    public function test_admin_can_open_document_detail_from_web(): void
    {
        $document = $this->documentFixture();

        $this->actingAs($this->userWithRole(RoleName::Admin), 'web')
            ->get('/documents/'.$document->document_reference)
            ->assertOk()
            ->assertSee($document->document_reference);

        $this->actingAs($this->userWithRole(RoleName::Admin), 'web')
            ->get('/documents/'.$document->document_reference.'/history')
            ->assertOk();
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
        $status = DocumentStatus::query()->where('code', 'VALID')->firstOrFail();
        $source = DataSource::query()->where('source_name', 'DUKCAPIL_SIMULASI')->firstOrFail();

        $document = Document::factory()->create([
            'document_type_id' => $type->id,
            'data_source_id' => $source->id,
        ]);

        $document->subjects()->create([
            'person_id' => Person::factory()->create()->id,
            'subject_role' => 'OWNER',
        ]);

        $document->statusHistory()->create([
            'status_id' => $status->id,
            'data_source_id' => $source->id,
            'valid_from' => now()->subDay(),
            'recorded_at' => now()->subDay(),
        ]);

        return $document->fresh();
    }
}
