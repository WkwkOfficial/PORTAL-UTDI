<?php

namespace Tests\Feature\Api;

use App\Models\Announcement;
use App\Models\Category;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalApiTest extends TestCase
{
    use RefreshDatabase;

    private Category $akademik;

    private Category $perpus;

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

        Service::create([
            'category_id' => $this->akademik->id,
            'card_title' => 'Kartu Akademik',
            'card_subtitle' => 'Subjudul akademik',
            'card_icon' => 'book-open',
            'card_col_span' => 1,
            'name' => 'Portal KRS',
            'description' => 'Isi KRS',
            'url' => 'https://example.com/krs',
            'link_type' => 'web',
            'keywords' => 'krs akademik',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        Service::create([
            'category_id' => $this->perpus->id,
            'card_title' => 'Kartu Perpustakaan',
            'card_subtitle' => 'Subjudul perpus',
            'card_icon' => 'library',
            'card_col_span' => 1,
            'name' => 'Katalog Buku',
            'description' => 'Cari buku',
            'url' => 'https://example.com/katalog',
            'link_type' => 'web',
            'is_active' => true,
            'sort_order' => 2,
        ]);

        Announcement::create([
            'category_id' => $this->akademik->id,
            'title' => 'Pengumuman KRS',
            'content' => 'Isi pengumuman',
            'published_at' => now(),
            'is_active' => true,
        ]);
    }

    public function test_portal_endpoint_returns_shared_payload(): void
    {
        $response = $this->getJson('/api/v1/portal');

        $response->assertOk()
            ->assertJsonPath('data.categories.0.id', 'Semua')
            ->assertJsonPath('data.meta.total_cards', 2)
            ->assertJsonPath('data.meta.total_services', 2)
            ->assertJsonStructure([
                'data' => [
                    'categories' => [['id', 'label', 'description']],
                    'cards' => [[
                        'id', 'category', 'title', 'subtitle', 'icon', 'colSpan',
                        'requiresStudentAccount', 'warningBadge', 'warningDetail',
                        'links' => [['title', 'url', 'type', 'typeLabel', 'note', 'keywords']],
                    ]],
                    'announcements' => [['id', 'title', 'content', 'is_active']],
                    'meta' => ['generated_at', 'total_cards', 'total_services'],
                ],
            ]);
    }

    public function test_portal_hides_inactive_and_expired_services(): void
    {
        Service::create([
            'category_id' => $this->akademik->id,
            'name' => 'Layanan Nonaktif',
            'url' => 'https://example.com/off',
            'link_type' => 'web',
            'is_active' => false,
        ]);

        Service::create([
            'category_id' => $this->akademik->id,
            'name' => 'Layanan Kedaluwarsa',
            'url' => 'https://example.com/expired',
            'link_type' => 'web',
            'is_active' => true,
            'expired_at' => now()->subDay(),
        ]);

        $response = $this->getJson('/api/v1/portal');

        $response->assertOk()
            ->assertJsonPath('data.meta.total_services', 2)
            ->assertDontSee('Layanan Nonaktif')
            ->assertDontSee('Layanan Kedaluwarsa');
    }

    public function test_services_can_be_filtered_by_query_and_category(): void
    {
        $this->getJson('/api/v1/services?q=krs')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Portal KRS');

        $this->getJson('/api/v1/services?category=perpustakaan')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Katalog Buku');
    }

    public function test_categories_and_announcements_endpoints(): void
    {
        $this->getJson('/api/v1/categories')
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.slug', 'akademik');

        $this->getJson('/api/v1/announcements')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.title', 'Pengumuman KRS');
    }
}
