<?php

namespace Tests\Feature\Api;

use App\Models\Category;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AdminServiceApiTest extends TestCase
{
    use RefreshDatabase;

    private Category $akademik;

    private Category $perpus;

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

        $this->perpus = Category::create([
            'name' => 'Perpustakaan',
            'slug' => 'perpustakaan',
            'description' => 'Layanan perpustakaan',
        ]);

        $this->superAdmin = User::factory()->superAdmin()->create();
        $this->divisionAdmin = User::factory()->divisionAdmin($this->akademik)->create();
    }

    /**
     * @return array<string, mixed>
     */
    private function servicePayload(int $categoryId, array $overrides = []): array
    {
        return array_merge([
            'category_id' => $categoryId,
            'card_title' => 'Kartu Akademik',
            'card_subtitle' => 'Subjudul',
            'card_icon' => 'book-open',
            'card_col_span' => 1,
            'name' => 'Portal KRS',
            'description' => 'Isi KRS',
            'url' => 'https://example.com/krs',
            'link_type' => 'web',
            'keywords' => 'krs',
            'sort_order' => 1,
            'is_active' => true,
            'is_student_only' => false,
        ], $overrides);
    }

    public function test_super_admin_can_manage_services(): void
    {
        Sanctum::actingAs($this->superAdmin);

        $create = $this->postJson('/api/v1/admin/services', $this->servicePayload($this->perpus->id));
        $create->assertStatus(201)
            ->assertJsonPath('data.name', 'Portal KRS')
            ->assertJsonPath('data.category.slug', 'perpustakaan');

        $id = $create->json('data.id');

        $this->getJson('/api/v1/admin/services')
            ->assertOk()
            ->assertJsonPath('meta.status', 'active');

        $this->putJson("/api/v1/admin/services/{$id}", $this->servicePayload($this->perpus->id, ['name' => 'Portal KRS Baru']))
            ->assertOk()
            ->assertJsonPath('data.name', 'Portal KRS Baru');

        $this->deleteJson("/api/v1/admin/services/{$id}")->assertOk();
        $this->assertSoftDeleted('services', ['id' => $id]);

        $this->postJson("/api/v1/admin/services/{$id}/restore")->assertOk();
        $this->assertNotSoftDeleted('services', ['id' => $id]);
    }

    public function test_division_admin_only_sees_and_manages_own_category(): void
    {
        $own = Service::create($this->servicePayload($this->akademik->id));
        $foreign = Service::create($this->servicePayload($this->perpus->id, ['name' => 'Layanan Perpus']));

        Sanctum::actingAs($this->divisionAdmin);

        $list = $this->getJson('/api/v1/admin/services')->assertOk();
        $list->assertJsonCount(1, 'data')->assertJsonPath('data.0.id', $own->id);

        $this->getJson("/api/v1/admin/services/{$foreign->id}")->assertForbidden();
        $this->putJson("/api/v1/admin/services/{$foreign->id}", $this->servicePayload($this->perpus->id))
            ->assertForbidden();
        $this->deleteJson("/api/v1/admin/services/{$foreign->id}")->assertForbidden();

        $store = $this->postJson('/api/v1/admin/services', $this->servicePayload($this->perpus->id, [
            'name' => 'Layanan Divisi Akademik',
        ]));
        $store->assertStatus(201)->assertJsonPath('data.category_id', $this->akademik->id);
    }

    public function test_admin_meta_returns_reference_data(): void
    {
        Sanctum::actingAs($this->divisionAdmin);

        $this->getJson('/api/v1/admin/meta')
            ->assertOk()
            ->assertJsonCount(1, 'data.categories')
            ->assertJsonPath('data.categories.0.slug', 'akademik')
            ->assertJsonStructure(['data' => ['link_types', 'existing_card_titles', 'existing_card_subtitles']]);
    }

    public function test_service_validation_errors_are_returned_as_json(): void
    {
        Sanctum::actingAs($this->superAdmin);

        $this->postJson('/api/v1/admin/services', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['category_id', 'name', 'url', 'link_type']);
    }
}
