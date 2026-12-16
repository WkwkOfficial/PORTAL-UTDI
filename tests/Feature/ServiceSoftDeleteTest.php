<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ServiceSoftDeleteTest extends TestCase
{
    use RefreshDatabase;

    private function createService(string $name = 'Portal KRS'): Service
    {
        $category = Category::firstOrCreate(
            ['slug' => 'akademik'],
            [
                'name' => 'Akademik',
                'description' => 'Layanan akademik',
            ],
        );

        return Service::create([
            'category_id' => $category->id,
            'card_title' => 'Kartu Akademik',
            'card_subtitle' => 'Subjudul',
            'card_icon' => 'book-open',
            'card_col_span' => 1,
            'name' => $name,
            'description' => 'Isi layanan',
            'url' => 'https://example.com/krs',
            'link_type' => 'web',
            'is_active' => true,
            'is_student_only' => false,
            'sort_order' => 1,
        ]);
    }

    public function test_soft_deleting_service_hides_it_from_portal_and_active_admin_list(): void
    {
        $user = User::factory()->superAdmin()->create();
        $service = $this->createService();

        $this->getJson('/api/v1/portal')
            ->assertOk()
            ->assertSee('Portal KRS');

        Sanctum::actingAs($user);

        $this->deleteJson("/api/v1/admin/services/{$service->id}")->assertOk();
        $this->assertSoftDeleted('services', ['id' => $service->id]);

        $this->getJson('/api/v1/portal')
            ->assertOk()
            ->assertDontSee('Portal KRS');

        $this->getJson('/api/v1/admin/services')
            ->assertOk()
            ->assertJsonCount(0, 'data')
            ->assertJsonPath('meta.trashed_count', 1);
    }

    public function test_admin_can_view_trashed_services_and_restore_them(): void
    {
        $user = User::factory()->superAdmin()->create();
        $service = $this->createService('Katalog Buku');
        $service->delete();

        Sanctum::actingAs($user);

        $this->getJson('/api/v1/admin/services?status=trashed')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Katalog Buku')
            ->assertJsonPath('meta.trashed_count', 1);

        $this->postJson("/api/v1/admin/services/{$service->id}/restore")->assertOk();
        $this->assertNotSoftDeleted('services', ['id' => $service->id]);

        $this->getJson('/api/v1/portal')
            ->assertOk()
            ->assertSee('Katalog Buku');
    }

    public function test_guest_cannot_restore_trashed_service(): void
    {
        $service = $this->createService('Jadwal Lab');
        $service->delete();

        $this->postJson("/api/v1/admin/services/{$service->id}/restore")
            ->assertUnauthorized();

        $this->assertSoftDeleted('services', ['id' => $service->id]);
    }
}
