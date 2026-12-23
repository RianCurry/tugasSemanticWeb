<?php

namespace Tests\Feature;

use App\Enums\RoleName;
use App\Models\DataSource;
use App\Models\Document;
use App\Models\DocumentStatus;
use App\Models\DocumentType;
use App\Models\Identity;
use App\Models\Person;
use App\Models\Role;
use App\Models\User;
use App\Services\Security\PiiProtector;
use Database\Seeders\ReferenceDataSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebFrontendTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([RoleSeeder::class, ReferenceDataSeeder::class]);
    }

    public function test_guests_are_redirected_from_protected_pages(): void
    {
        foreach (['/dashboard', '/account', '/admin/sources', '/admin/status', '/admin/users'] as $path) {
            $this->get($path)->assertRedirect('/login');
        }
    }

    public function test_guest_can_open_public_search_page(): void
    {
        $this->get('/')->assertOk()->assertSee('PAO Semantic');
        $this->get('/search')->assertOk()->assertSee('Pencarian Data Penduduk');
    }

    public function test_user_can_open_dashboard_and_search_form(): void
    {
        $user = $this->userWithRole(RoleName::User);

        $this->actingAs($user)->get('/dashboard')
            ->assertOk()
            ->assertSee('Dashboard')
            ->assertSee('Pencarian Warga');

        $this->actingAs($user)->get('/search')
            ->assertOk()
            ->assertSee('Pencarian Data Penduduk')
            ->assertSee('Nama ibu kandung');
    }

    public function test_search_requires_at_least_two_attributes(): void
    {
        $operator = $this->userWithRole(RoleName::User);

        $this->actingAs($operator)
            ->from('/search')
            ->post('/search', ['full_name' => 'Budi Santoso'])
            ->assertRedirect('/search')
            ->assertSessionHasErrors('criteria');
    }

    public function test_search_results_render_match_status_for_admin(): void
    {
        $admin = $this->userWithRole(RoleName::Admin);
        [$document, $person] = $this->documentFixture('Budi Santoso', '1990-05-17');

        $this->actingAs($admin)
            ->post('/search', [
                'full_name' => 'Budi Santoso',
                'birth_date' => '1990-05-17',
            ])
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertSee('Cocok penuh')
            ->assertSee($document->document_reference)
            ->assertSee('KTP Elektronik');
    }

    public function test_search_results_hide_raw_identity_numbers(): void
    {
        $operator = $this->userWithRole(RoleName::User);
        [, $person] = $this->documentFixture('Siti Aminah', '1985-03-12', '3273010101010001');

        $this->actingAs($operator)
            ->post('/search', [
                'full_name' => 'Siti Aminah',
                'birth_date' => '1985-03-12',
            ])
            ->assertOk()
            ->assertDontSee('3273010101010001');
    }

    public function test_ambiguous_search_shows_manual_verification_notice(): void
    {
        $operator = $this->userWithRole(RoleName::User);
        $this->person('Budi Santoso', '1990-05-17');
        $this->person('Budi Santoso', '1990-05-17');

        $this->actingAs($operator)
            ->post('/search', [
                'full_name' => 'Budi Santoso',
                'birth_date' => '1990-05-17',
            ])
            ->assertOk()
            ->assertSee('Ambigu')
            ->assertSee('verifikasi manual');
    }

    public function test_citizen_detail_masks_identity_numbers_for_admin(): void
    {
        $admin = $this->userWithRole(RoleName::Admin);
        $person = $this->person('Rina Wulandari', '1992-07-08', '3273010101019999');

        $this->actingAs($admin)
            ->get('/citizens/'.$person->person_reference)
            ->assertOk()
            ->assertSee('Rina Wulandari')
            ->assertSee('9999')
            ->assertDontSee('3273010101019999');
    }

    public function test_user_cannot_view_citizen_detail(): void
    {
        $user = $this->userWithRole(RoleName::User);
        $person = $this->person('Rina Wulandari', '1992-07-08');

        $this->actingAs($user)
            ->get('/citizens/'.$person->person_reference)
            ->assertForbidden();
    }

    public function test_citizen_detail_returns_not_found_for_invalid_reference(): void
    {
        $admin = $this->userWithRole(RoleName::Admin);

        $this->actingAs($admin)
            ->get('/citizens/not-a-reference')
            ->assertNotFound();
    }

    public function test_admin_can_view_document_detail_and_history(): void
    {
        $admin = $this->userWithRole(RoleName::Admin);
        [$document] = $this->documentFixture('Budi Santoso', '1990-05-17');

        $this->actingAs($admin)
            ->get('/documents/'.$document->document_reference)
            ->assertOk()
            ->assertSee('KTP Elektronik')
            ->assertSee('DUKCAPIL_SIMULASI')
            ->assertDontSee('encrypted-secret-number');

        $this->actingAs($admin)
            ->get('/documents/'.$document->document_reference.'/history')
            ->assertOk()
            ->assertSee('Riwayat status')
            ->assertSee('VALID');
    }

    public function test_user_cannot_view_document_pages(): void
    {
        $user = $this->userWithRole(RoleName::User);
        [$document] = $this->documentFixture('Budi Santoso', '1990-05-17');

        $this->actingAs($user)
            ->get('/documents/'.$document->document_reference)
            ->assertForbidden();

        $this->actingAs($user)
            ->get('/documents/'.$document->document_reference.'/history')
            ->assertForbidden();
    }

    public function test_sources_and_status_pages_render_for_admin(): void
    {
        $admin = $this->userWithRole(RoleName::Admin);

        $this->actingAs($admin)->get('/admin/sources')
            ->assertOk()
            ->assertSee('DUKCAPIL_SIMULASI');

        $this->actingAs($admin)->get('/admin/status')
            ->assertOk()
            ->assertSee('Status sistem')
            ->assertSee('PostgreSQL');
    }

    public function test_account_page_shows_roles_and_capabilities(): void
    {
        $operator = $this->userWithRole(RoleName::User);

        $this->actingAs($operator)->get('/account')
            ->assertOk()
            ->assertSee($operator->email)
            ->assertSee('User')
            ->assertSee('Pencarian penduduk');
    }

    public function test_admin_pages_enforce_role_restrictions(): void
    {
        $user = $this->userWithRole(RoleName::User);
        $admin = $this->userWithRole(RoleName::Admin);

        $this->actingAs($user)->get('/admin/users')->assertForbidden();
        $this->actingAs($user)->get('/admin/audit-logs')->assertForbidden();
        $this->actingAs($user)->get('/admin/ontology')->assertForbidden();
        $this->actingAs($user)->get('/admin/sources')->assertForbidden();
        $this->actingAs($user)->get('/admin/status')->assertForbidden();

        $this->actingAs($admin)->get('/admin/users')->assertOk()->assertSee($user->email);
        $this->actingAs($admin)->get('/admin/audit-logs')->assertOk();
        $this->actingAs($admin)->get('/admin/ontology')->assertOk()->assertSee('Ontologi PAO');
        $this->actingAs($admin)->get('/admin/sources')->assertOk();
        $this->actingAs($admin)->get('/admin/status')->assertOk();
    }

    public function test_search_is_visible_in_audit_log_for_administrator(): void
    {
        $operator = $this->userWithRole(RoleName::User);
        $admin = $this->userWithRole(RoleName::Admin);
        $this->person('Budi Santoso', '1990-05-17');

        $this->actingAs($operator)->post('/search', [
            'full_name' => 'Budi Santoso',
            'birth_date' => '1990-05-17',
        ])->assertOk();

        $this->actingAs($admin)->get('/admin/audit-logs')
            ->assertOk()
            ->assertSee($operator->name)
            ->assertSee('Cocok penuh');
    }

    /**
     * @return array{0: Document, 1: Person}
     */
    private function documentFixture(string $fullName, string $birthDate, ?string $nik = null): array
    {
        $type = DocumentType::query()->where('code', 'KTP_EL')->firstOrFail();
        $valid = DocumentStatus::query()->where('code', 'VALID')->firstOrFail();
        $source = DataSource::query()->where('source_name', 'DUKCAPIL_SIMULASI')->firstOrFail();

        $person = $this->person($fullName, $birthDate, $nik);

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

        return [$document->fresh(), $person];
    }

    private function person(string $fullName, string $birthDate, ?string $nik = null): Person
    {
        $person = Person::factory()->create([
            'full_name' => $fullName,
            'birth_date' => $birthDate,
        ]);

        if ($nik !== null) {
            $protector = app(PiiProtector::class);

            Identity::factory()->create([
                'person_id' => $person->id,
                'identity_number_encrypted' => $protector->encrypt($nik),
                'identity_number_hash' => $protector->fingerprint($nik),
            ]);
        }

        return $person;
    }

    private function userWithRole(RoleName $role): User
    {
        $roleModel = Role::query()->where('name', $role->value)->firstOrFail();

        $user = User::factory()->create();
        $user->roles()->attach($roleModel);

        return $user;
    }
}
