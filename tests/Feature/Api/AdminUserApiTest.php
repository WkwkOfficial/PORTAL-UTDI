<?php

namespace Tests\Feature\Api;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AdminUserApiTest extends TestCase
{
    use RefreshDatabase;

    private Category $akademik;

    private User $superAdmin;

    private User $divisionAdmin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->akademik = Category::create([
            'name' => 'Akademik',
            'slug' => 'akademik',
            'description' => 'Layanan akademik',
        ]);

        $this->superAdmin = User::factory()->superAdmin()->create();
        $this->divisionAdmin = User::factory()->divisionAdmin($this->akademik)->create();
    }

    public function test_division_admin_cannot_access_user_management(): void
    {
        Sanctum::actingAs($this->divisionAdmin);

        $this->getJson('/api/v1/admin/users')->assertForbidden();
        $this->postJson('/api/v1/admin/users', [])->assertForbidden();
    }

    public function test_super_admin_can_create_update_and_delete_division_account(): void
    {
        Sanctum::actingAs($this->superAdmin);

        $create = $this->postJson('/api/v1/admin/users', [
            'name' => 'Admin Baru',
            'email' => 'admin.baru@utdi.ac.id',
            'role' => User::ROLE_DIVISION_ADMIN,
            'category_id' => $this->akademik->id,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $create->assertStatus(201)
            ->assertJsonPath('data.role', User::ROLE_DIVISION_ADMIN)
            ->assertJsonPath('data.category.slug', 'akademik')
            ->assertJsonMissingPath('data.password');

        $id = $create->json('data.id');

        $this->putJson("/api/v1/admin/users/{$id}", [
            'name' => 'Admin Diperbarui',
            'email' => 'admin.baru@utdi.ac.id',
            'role' => User::ROLE_DIVISION_ADMIN,
            'category_id' => $this->akademik->id,
        ])->assertOk()->assertJsonPath('data.name', 'Admin Diperbarui');

        $this->deleteJson("/api/v1/admin/users/{$id}")->assertOk();
        $this->assertDatabaseMissing('users', ['id' => $id]);
    }

    public function test_creating_division_admin_requires_category(): void
    {
        Sanctum::actingAs($this->superAdmin);

        $this->postJson('/api/v1/admin/users', [
            'name' => 'Admin Baru',
            'email' => 'admin.baru@utdi.ac.id',
            'role' => User::ROLE_DIVISION_ADMIN,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertStatus(422)->assertJsonValidationErrors('category_id');
    }

    public function test_creating_super_admin_clears_category(): void
    {
        Sanctum::actingAs($this->superAdmin);

        $this->postJson('/api/v1/admin/users', [
            'name' => 'Super Baru',
            'email' => 'super.baru@utdi.ac.id',
            'role' => User::ROLE_SUPER_ADMIN,
            'category_id' => $this->akademik->id,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertStatus(201)
            ->assertJsonPath('data.category_id', null);
    }

    public function test_super_admin_cannot_delete_themselves(): void
    {
        Sanctum::actingAs($this->superAdmin);

        $this->deleteJson("/api/v1/admin/users/{$this->superAdmin->id}")
            ->assertStatus(422)
            ->assertJsonValidationErrors('user');
    }

    public function test_user_index_can_be_filtered_by_division_and_search(): void
    {
        Sanctum::actingAs($this->superAdmin);

        User::factory()->divisionAdmin($this->akademik)->create([
            'name' => 'Cari Aku',
            'email' => 'cari@utdi.ac.id',
        ]);

        $this->getJson('/api/v1/admin/users?division=super_admin')
            ->assertOk()
            ->assertJsonCount(1, 'data');

        $this->getJson('/api/v1/admin/users?q=cari')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.email', 'cari@utdi.ac.id');
    }
}
