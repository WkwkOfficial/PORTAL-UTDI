<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class DivisionAccessTest extends TestCase
{
    use RefreshDatabase;

    private Category $akademik;

    private Category $perpus;

    private Service $akademikService;

    private Service $perpusService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->akademik = Category::create([
            'name' => 'Akademik',
            'slug' => 'akademik',
            'description' => 'Layanan akademik',
        ]);

        $this->perpus = Category::create([
            'name' => 'Perpustakaan',
            'slug' => 'perpustakaan',
            'description' => 'Layanan perpustakaan',
        ]);

        $this->akademikService = Service::create([
            'category_id' => $this->akademik->id,
            'card_title' => 'Kartu Akademik',
            'card_subtitle' => 'Subjudul Akademik',
            'card_icon' => 'book-open',
            'card_col_span' => 1,
            'name' => 'Portal KRS Akademik',
            'description' => 'Isi KRS',
            'url' => 'https://example.com/krs',
            'link_type' => 'web',
            'is_active' => true,
            'is_student_only' => false,
            'sort_order' => 1,
        ]);

        $this->perpusService = Service::create([
            'category_id' => $this->perpus->id,
            'card_title' => 'Kartu Perpustakaan',
            'card_subtitle' => 'Subjudul Perpus',
            'card_icon' => 'library',
            'card_col_span' => 1,
            'name' => 'Katalog OPAC Perpus',
            'description' => 'Cari buku',
            'url' => 'https://example.com/opac',
            'link_type' => 'web',
            'is_active' => true,
            'is_student_only' => false,
            'sort_order' => 1,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function servicePayload(int $categoryId, array $overrides = []): array
    {
        return array_merge([
            'category_id' => $categoryId,
            'card_title' => 'Kartu Akademik',
            'card_icon' => 'book-open',
            'card_col_span' => 1,
            'name' => 'Jadwal Yudisium Baru',
            'url' => 'https://example.com/yudisium',
            'link_type' => 'form',
            'is_active' => true,
        ], $overrides);
    }

    public function test_admin_seeder_creates_super_admin_and_each_division_account(): void
    {
        $this->seed(AdminSeeder::class);

        $this->assertDatabaseHas('users', [
            'email' => 'admin@utdi.ac.id',
            'role' => User::ROLE_SUPER_ADMIN,
            'category_id' => null,
        ]);

        $this->assertDatabaseHas('users', [
            'email' => 'akademik@utdi.ac.id',
            'role' => User::ROLE_DIVISION_ADMIN,
            'category_id' => $this->akademik->id,
        ]);

        $this->assertDatabaseHas('users', [
            'email' => 'perpus@utdi.ac.id',
            'role' => User::ROLE_DIVISION_ADMIN,
            'category_id' => $this->perpus->id,
        ]);

        $uptLab = Category::where('slug', 'upt-lab-sertifikasi')->first();
        $this->assertNotNull($uptLab);
        $this->assertDatabaseHas('users', [
            'email' => 'uptlab@utdi.ac.id',
            'role' => User::ROLE_DIVISION_ADMIN,
            'category_id' => $uptLab->id,
        ]);
    }

    public function test_division_admin_only_sees_and_searches_own_division_services(): void
    {
        $akademikAdmin = User::factory()->divisionAdmin($this->akademik)->create();
        $this->perpusService->delete();

        Sanctum::actingAs($akademikAdmin);

        $this->getJson('/api/v1/admin/services?category_id='.$this->perpus->id)
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $this->akademikService->id)
            ->assertJsonMissing(['id' => $this->perpusService->id]);

        $this->getJson('/api/v1/admin/services?status=trashed')
            ->assertOk()
            ->assertJsonCount(0, 'data')
            ->assertJsonPath('meta.trashed_count', 0);

        $this->getJson('/api/v1/admin/meta')
            ->assertOk()
            ->assertJsonCount(1, 'data.categories')
            ->assertJsonPath('data.categories.0.id', $this->akademik->id)
            ->assertJsonPath('data.existing_card_titles', ['Kartu Akademik']);
    }

    public function test_division_admin_can_manage_own_division_but_is_forbidden_from_other_divisions(): void
    {
        $akademikAdmin = User::factory()->divisionAdmin($this->akademik)->create();

        Sanctum::actingAs($akademikAdmin);

        $this->postJson('/api/v1/admin/services', $this->servicePayload($this->akademik->id))
            ->assertCreated()
            ->assertJsonPath('data.category_id', $this->akademik->id);

        $this->assertDatabaseHas('services', [
            'name' => 'Jadwal Yudisium Baru',
            'category_id' => $this->akademik->id,
        ]);

        $this->postJson('/api/v1/admin/services', $this->servicePayload($this->perpus->id, [
            'name' => 'Link Paksa Divisi Sendiri',
        ]))
            ->assertCreated()
            ->assertJsonPath('data.category_id', $this->akademik->id);

        $this->assertDatabaseMissing('services', ['name' => 'Link Paksa Divisi Sendiri', 'category_id' => $this->perpus->id]);

        $this->getJson("/api/v1/admin/services/{$this->perpusService->id}")->assertForbidden();

        $this->putJson("/api/v1/admin/services/{$this->perpusService->id}", $this->servicePayload($this->perpus->id, [
            'name' => 'Diubah Akademik',
        ]))->assertForbidden();

        $this->putJson("/api/v1/admin/services/{$this->akademikService->id}", $this->servicePayload($this->perpus->id, [
            'name' => 'Dipindah Divisi',
        ]))->assertForbidden();

        $this->assertDatabaseHas('services', [
            'id' => $this->akademikService->id,
            'category_id' => $this->akademik->id,
        ]);

        $this->deleteJson("/api/v1/admin/services/{$this->perpusService->id}")->assertForbidden();
        $this->assertNotSoftDeleted('services', ['id' => $this->perpusService->id]);

        $this->deleteJson("/api/v1/admin/services/{$this->akademikService->id}")->assertOk();
        $this->assertSoftDeleted('services', ['id' => $this->akademikService->id]);

        $this->postJson("/api/v1/admin/services/{$this->akademikService->id}/restore")->assertOk();
        $this->assertNotSoftDeleted('services', ['id' => $this->akademikService->id]);

        $this->perpusService->delete();
        $this->postJson("/api/v1/admin/services/{$this->perpusService->id}/restore")->assertForbidden();
        $this->assertSoftDeleted('services', ['id' => $this->perpusService->id]);
    }

    public function test_unassigned_division_admin_is_blocked_from_admin_services(): void
    {
        $unassigned = User::factory()->create([
            'role' => User::ROLE_DIVISION_ADMIN,
            'category_id' => null,
        ]);

        Sanctum::actingAs($unassigned);

        $this->getJson('/api/v1/admin/services')->assertForbidden();
    }

    public function test_division_admin_cannot_access_user_management_while_super_admin_can(): void
    {
        $akademikAdmin = User::factory()->divisionAdmin($this->akademik)->create();
        $superAdmin = User::factory()->superAdmin()->create();

        Sanctum::actingAs($akademikAdmin);

        $this->getJson('/api/v1/admin/users')->assertForbidden();

        $this->postJson('/api/v1/admin/users', [
            'name' => 'Hacker',
            'email' => 'hacker@utdi.ac.id',
            'role' => User::ROLE_SUPER_ADMIN,
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ])->assertForbidden();

        Sanctum::actingAs($superAdmin);

        $this->getJson('/api/v1/admin/services')
            ->assertOk()
            ->assertJsonCount(2, 'data');

        $this->postJson('/api/v1/admin/users', [
            'name' => 'Staff Perpus 2',
            'email' => 'perpus2@utdi.ac.id',
            'role' => User::ROLE_DIVISION_ADMIN,
            'category_id' => $this->perpus->id,
            'password' => 'PerpusBaru2026!',
            'password_confirmation' => 'PerpusBaru2026!',
        ])->assertCreated();

        $created = User::where('email', 'perpus2@utdi.ac.id')->first();
        $this->assertNotNull($created);
        $this->assertSame(User::ROLE_DIVISION_ADMIN, $created->role);
        $this->assertSame($this->perpus->id, $created->category_id);
        $this->assertTrue(Hash::check('PerpusBaru2026!', $created->password));

        $this->putJson("/api/v1/admin/users/{$created->id}", [
            'name' => 'Staff Akademik 2',
            'email' => 'perpus2@utdi.ac.id',
            'role' => User::ROLE_DIVISION_ADMIN,
            'category_id' => $this->akademik->id,
        ])->assertOk();

        $created->refresh();
        $this->assertSame($this->akademik->id, $created->category_id);

        $this->deleteJson("/api/v1/admin/users/{$superAdmin->id}")
            ->assertStatus(422)
            ->assertJsonValidationErrors('user');
        $this->assertDatabaseHas('users', ['id' => $superAdmin->id]);

        $this->deleteJson("/api/v1/admin/users/{$created->id}")->assertOk();
        $this->assertDatabaseMissing('users', ['id' => $created->id]);
    }
}
