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
use App\Models\SearchAuditLog;
use App\Models\User;
use App\Services\Security\PiiProtector;
use Database\Seeders\ReferenceDataSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class SecurityTest extends TestCase
{
    use RefreshDatabase;

    private const NIK = '3273010101017777';

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([RoleSeeder::class, ReferenceDataSeeder::class]);
    }

    public function test_search_and_document_api_do_not_expose_sensitive_numbers(): void
    {
        $operator = $this->userWithRole(RoleName::Operator);
        [$document, $person] = $this->sensitiveFixture();

        Sanctum::actingAs($operator);

        $search = $this->postJson('/api/v1/search/citizens', [
            'full_name' => $person->full_name,
            'birth_date' => $person->birth_date->toDateString(),
        ])->assertOk();

        $documentResponse = $this->getJson('/api/v1/documents/'.$document->document_reference)
            ->assertOk();

        foreach ([$search, $documentResponse] as $response) {
            $content = $response->getContent();

            $this->assertStringNotContainsString(self::NIK, $content);
            $this->assertStringNotContainsString('encrypted-secret-number', $content);
            $this->assertStringNotContainsString('identity_number_encrypted', $content);
            $this->assertStringNotContainsString('document_number_encrypted', $content);
            $this->assertStringNotContainsString('identity_number_hash', $content);
        }
    }

    public function test_web_citizen_and_document_pages_do_not_expose_sensitive_numbers(): void
    {
        $operator = $this->userWithRole(RoleName::Operator);
        [$document, $person] = $this->sensitiveFixture();

        $citizen = $this->actingAs($operator)
            ->get('/citizens/'.$person->person_reference)
            ->assertOk();

        $documentPage = $this->actingAs($operator)
            ->get('/documents/'.$document->document_reference)
            ->assertOk();

        foreach ([$citizen, $documentPage] as $response) {
            $content = $response->getContent();

            $this->assertStringNotContainsString(self::NIK, $content);
            $this->assertStringNotContainsString('encrypted-secret-number', $content);
        }
    }

    public function test_guest_cannot_access_sensitive_web_pages(): void
    {
        [$document, $person] = $this->sensitiveFixture();

        $paths = [
            '/citizens/'.$person->person_reference,
            '/documents/'.$document->document_reference,
            '/documents/'.$document->document_reference.'/history',
            '/admin/users',
            '/admin/audit-logs',
            '/admin/ontology',
        ];

        foreach ($paths as $path) {
            $this->get($path)->assertRedirect('/login');
        }
    }

    public function test_web_login_is_rate_limited(): void
    {
        config([
            'pao.auth.login_max_attempts' => 2,
            'pao.auth.login_decay_seconds' => 60,
        ]);

        $payload = ['email' => 'web-rate-limited@pao.test', 'password' => 'wrong-password'];

        $this->from('/login')->post('/login', $payload)->assertStatus(302);
        $this->from('/login')->post('/login', $payload)->assertStatus(302);
        $this->from('/login')->post('/login', $payload)->assertStatus(429);
    }

    public function test_search_audit_does_not_store_raw_identity_values(): void
    {
        $operator = $this->userWithRole(RoleName::Operator);
        [, $person] = $this->sensitiveFixture();

        Sanctum::actingAs($operator);

        $this->postJson('/api/v1/search/citizens', [
            'full_name' => $person->full_name,
            'birth_date' => $person->birth_date->toDateString(),
            'identity_number' => self::NIK,
        ])->assertOk();

        $log = SearchAuditLog::query()->sole();
        $raw = (string) json_encode($log->getAttributes());

        $this->assertStringNotContainsString(mb_strtolower($person->full_name), mb_strtolower($raw));
        $this->assertStringNotContainsString($person->birth_date->toDateString(), $raw);
        $this->assertStringNotContainsString(self::NIK, $raw);
        $this->assertMatchesRegularExpression('/^[a-f0-9]{64}$/', $log->criteria_fingerprint);
    }

    public function test_person_names_are_escaped_to_prevent_xss(): void
    {
        $operator = $this->userWithRole(RoleName::Operator);
        $person = Person::factory()->create([
            'full_name' => '<script>alert("xss")</script>',
            'birth_date' => '1990-01-01',
        ]);

        $this->actingAs($operator)
            ->get('/citizens/'.$person->person_reference)
            ->assertOk()
            ->assertDontSee('<script>alert("xss")</script>', false)
            ->assertSee('&lt;script&gt;alert', false);
    }

    public function test_authenticated_api_rate_limiter_blocks_excessive_requests(): void
    {
        config(['pao.auth.api_rate_per_minute' => 2]);

        Sanctum::actingAs($this->userWithRole(RoleName::Operator));

        $this->getJson('/api/v1/auth/me')->assertOk();
        $this->getJson('/api/v1/auth/me')->assertOk();
        $this->getJson('/api/v1/auth/me')->assertStatus(429);
    }

    public function test_sparql_is_not_exposed_through_the_application(): void
    {
        Sanctum::actingAs($this->userWithRole(RoleName::Administrator));

        foreach (['/sparql', '/api/v1/sparql', '/api/sparql'] as $path) {
            $this->getJson($path)->assertNotFound();
        }

        $this->getJson('/api/v1/sparql?query=SELECT%20*%20WHERE%20%7B%3Fs%20%3Fp%20%3Fo%7D')
            ->assertNotFound();
    }

    public function test_search_input_cannot_inject_sql(): void
    {
        $operator = $this->userWithRole(RoleName::Operator);

        Sanctum::actingAs($operator);

        $this->postJson('/api/v1/search/citizens', [
            'full_name' => "' OR 1=1 --",
            'birth_date' => '1990-01-01',
        ])
            ->assertOk()
            ->assertJsonPath('data.match_status', 'no_match');
    }

    /**
     * @return array{0: Document, 1: Person}
     */
    private function sensitiveFixture(): array
    {
        $protector = app(PiiProtector::class);

        $person = Person::factory()->create([
            'full_name' => 'Budi Santoso',
            'birth_date' => '1990-05-17',
        ]);

        Identity::factory()->create([
            'person_id' => $person->id,
            'identity_number_encrypted' => $protector->encrypt(self::NIK),
            'identity_number_hash' => $protector->fingerprint(self::NIK),
        ]);

        $document = Document::factory()->create([
            'document_type_id' => DocumentType::query()->where('code', 'KTP_EL')->firstOrFail()->id,
            'data_source_id' => DataSource::query()->where('source_name', 'DUKCAPIL_SIMULASI')->firstOrFail()->id,
            'document_number_encrypted' => 'encrypted-secret-number',
        ]);

        $document->subjects()->create([
            'person_id' => $person->id,
            'subject_role' => 'OWNER',
        ]);

        $document->statusHistory()->create([
            'status_id' => DocumentStatus::query()->where('code', 'VALID')->firstOrFail()->id,
            'data_source_id' => $document->data_source_id,
            'valid_from' => now()->subDay(),
            'recorded_at' => now()->subDay(),
        ]);

        return [$document->fresh(), $person];
    }

    private function userWithRole(RoleName $role): User
    {
        $roleModel = Role::query()->where('name', $role->value)->firstOrFail();

        $user = User::factory()->create();
        $user->roles()->attach($roleModel);

        return $user;
    }
}
