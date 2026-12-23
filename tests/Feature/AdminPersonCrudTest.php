<?php

namespace Tests\Feature;

use App\Enums\RoleName;
use App\Exceptions\SemanticUnavailableException;
use App\Models\AdministrativeRegion;
use App\Models\Person;
use App\Models\Role;
use App\Models\SearchAuditLog;
use App\Models\User;
use App\Services\Security\PiiProtector;
use App\Services\Semantic\SemanticSyncService;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Tests\TestCase;

class AdminPersonCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleSeeder::class);
        config(['pao.pii.hmac_key' => 'test-hmac-key']);
    }

    public function test_admin_can_login_and_access_dashboard(): void
    {
        $admin = $this->adminUser('PaoSemantic#Test2026!');

        $response = $this->post('/login', [
            'email' => 'admin',
            'password' => 'PaoSemantic#Test2026!',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($admin);
        $this->get('/dashboard')->assertOk();
    }

    public function test_admin_can_create_person(): void
    {
        $admin = $this->adminUser();
        $region = $this->region();
        $this->mockSemanticSync();

        $response = $this->actingAs($admin)->post(route('admin.persons.store'), $this->validPayload($region->id));

        $person = Person::query()->where('full_name', 'Budi Santoso')->first();
        $this->assertNotNull($person);
        $response->assertRedirect(route('admin.persons.show', $person));

        $this->assertDatabaseHas('persons', [
            'id' => $person->id,
            'full_name' => 'Budi Santoso',
            'gender_code' => 'MALE',
            'birth_region_id' => $region->id,
        ]);
        $this->assertDatabaseCount('identities', 1);
        $identity = $person->identities()->firstOrFail();
        $this->assertNotSame('3273010101010001', $identity->identity_number_encrypted);
        $this->assertSame(app(PiiProtector::class)->fingerprint('3273010101010001'), $identity->identity_number_hash);
        $this->assertDatabaseHas('search_audit_logs', [
            'user_id' => $admin->id,
            'search_type' => 'PERSON_MANAGEMENT',
            'search_result' => 'CREATED',
        ]);
    }

    public function test_admin_can_read_person_list_and_detail(): void
    {
        $admin = $this->adminUser();
        $person = Person::factory()->create(['full_name' => 'Siti Aminah']);

        $this->actingAs($admin)->get(route('admin.persons.index'))
            ->assertOk()
            ->assertSee('Data penduduk')
            ->assertSee('Siti Aminah');

        $this->actingAs($admin)->get(route('admin.persons.show', $person))
            ->assertOk()
            ->assertSee('Siti Aminah')
            ->assertSee('Detail Data Penduduk');
    }

    public function test_admin_can_update_person(): void
    {
        $admin = $this->adminUser();
        $region = $this->region();
        $person = Person::factory()->create(['full_name' => 'Nama Lama', 'gender_code' => 'MALE']);
        $this->mockSemanticSync();

        $response = $this->actingAs($admin)->put(route('admin.persons.update', $person), [
            'full_name' => 'Nama Baru',
            'birth_date' => '1991-02-03',
            'gender_code' => 'FEMALE',
            'birth_region_id' => $region->id,
            'identity_type' => 'NIK',
            'identity_number' => '',
        ]);

        $response->assertRedirect(route('admin.persons.show', $person));
        $this->assertDatabaseHas('persons', [
            'id' => $person->id,
            'full_name' => 'Nama Baru',
            'gender_code' => 'FEMALE',
            'birth_region_id' => $region->id,
        ]);
        $this->assertDatabaseHas('search_audit_logs', [
            'user_id' => $admin->id,
            'search_type' => 'PERSON_MANAGEMENT',
            'search_result' => 'UPDATED',
        ]);
    }

    public function test_admin_can_delete_person_when_no_blocking_relations(): void
    {
        $admin = $this->adminUser();
        $person = Person::factory()->create(['full_name' => 'Hapus Saya']);
        $this->mockSemanticSync();

        $response = $this->actingAs($admin)->delete(route('admin.persons.destroy', $person));

        $response->assertRedirect(route('admin.persons.index'));
        $this->assertDatabaseMissing('persons', ['id' => $person->id]);
        $this->assertDatabaseHas('search_audit_logs', [
            'user_id' => $admin->id,
            'search_type' => 'PERSON_MANAGEMENT',
            'search_result' => 'DELETED',
        ]);
    }

    public function test_public_user_cannot_access_person_create_page(): void
    {
        $this->get(route('admin.persons.create'))->assertRedirect('/login');
    }

    public function test_public_user_cannot_access_crud_endpoints(): void
    {
        $person = Person::factory()->create();

        $this->get(route('admin.persons.index'))->assertRedirect('/login');
        $this->post(route('admin.persons.store'), $this->validPayload())->assertRedirect('/login');
        $this->put(route('admin.persons.update', $person), $this->validPayload())->assertRedirect('/login');
        $this->delete(route('admin.persons.destroy', $person))->assertRedirect('/login');
    }

    public function test_authenticated_non_admin_cannot_manage_persons(): void
    {
        $user = User::factory()->create(['account_status' => 'active']);
        $person = Person::factory()->create();

        $this->actingAs($user)->get(route('admin.persons.index'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.persons.create'))->assertForbidden();
        $this->actingAs($user)->post(route('admin.persons.store'), $this->validPayload())->assertForbidden();
        $this->actingAs($user)->get(route('admin.persons.edit', $person))->assertForbidden();
        $this->actingAs($user)->put(route('admin.persons.update', $person), $this->validPayload())->assertForbidden();
        $this->actingAs($user)->delete(route('admin.persons.destroy', $person))->assertForbidden();
    }

    public function test_admin_can_use_same_search_as_user(): void
    {
        $admin = $this->adminUser();
        Person::factory()->create(['full_name' => 'Warga Cari', 'birth_date' => '1990-01-01']);

        $this->actingAs($admin)->post('/search', [
            'full_name' => 'Warga Cari',
            'birth_date' => '1990-01-01',
        ])->assertOk()->assertSee('Warga Cari');
    }

    public function test_person_data_change_still_saved_when_fuseki_unavailable(): void
    {
        $admin = $this->adminUser();
        $mock = Mockery::mock(SemanticSyncService::class);
        $mock->shouldReceive('publish')->andThrow(new SemanticUnavailableException('Fuseki down'));
        $mock->shouldReceive('syncPerson')->andThrow(new SemanticUnavailableException('Fuseki down'));
        $this->app->instance(SemanticSyncService::class, $mock);

        $response = $this->actingAs($admin)->post(route('admin.persons.store'), $this->validPayload());

        $person = Person::query()->where('full_name', 'Budi Santoso')->first();
        $this->assertNotNull($person);
        $response->assertRedirect(route('admin.persons.show', $person));
        $response->assertSessionHas('status');
        $this->assertStringContainsString('sinkronisasi RDF/Fuseki gagal', (string) session('status'));
        $this->assertDatabaseHas('persons', ['id' => $person->id, 'full_name' => 'Budi Santoso']);
    }

    private function adminUser(string $password = 'password'): User
    {
        $user = User::factory()->create([
            'name' => 'admin',
            'email' => 'admin@pao.test',
            'password' => $password,
            'account_status' => 'active',
        ]);

        $role = Role::query()->where('name', RoleName::Admin->value)->firstOrFail();
        $user->roles()->syncWithoutDetaching([$role->id]);

        return $user;
    }

    private function region(): AdministrativeRegion
    {
        return AdministrativeRegion::query()->create([
            'region_code' => '3273',
            'region_name' => 'Kota Bandung',
            'region_type' => 'KOTA',
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validPayload(?int $regionId = null): array
    {
        return [
            'full_name' => 'Budi Santoso',
            'birth_date' => '1990-05-17',
            'gender_code' => 'MALE',
            'birth_region_id' => $regionId,
            'identity_type' => 'NIK',
            'identity_number' => '3273010101010001',
            'identity_valid_from' => '2020-01-01',
            'identity_valid_until' => '',
        ];
    }

    private function mockSemanticSync(): void
    {
        $mock = Mockery::mock(SemanticSyncService::class);
        $mock->shouldReceive('publish')->andReturn(['mappings_created' => 1, 'bytes' => 123]);
        $mock->shouldReceive('syncPerson')->andReturn(['mode' => 'delta', 'mapping_created' => false, 'bytes' => 123]);
        $mock->shouldReceive('deletePerson')->andReturn(['mode' => 'delta', 'mapping_deleted' => 1]);
        $this->app->instance(SemanticSyncService::class, $mock);
    }
}
