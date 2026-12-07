<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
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

        $this->actingAs($akademikAdmin)
            ->get(route('admin.services.index', ['category_id' => $this->perpus->id]))
            ->assertOk()
            ->assertSee('Portal KRS Akademik')
            ->assertDontSee('Katalog OPAC Perpus');

        $this->actingAs($akademikAdmin)
            ->get(route('admin.services.index', ['status' => 'trashed']))
            ->assertOk()
            ->assertDontSee('Katalog OPAC Perpus');

        $this->actingAs($akademikAdmin)
            ->get(route('admin.services.create'))
            ->assertOk()
            ->assertSee('Kartu Akademik')
            ->assertDontSee('Kartu Perpustakaan');
    }

    public function test_division_admin_can_manage_own_division_but_is_forbidden_from_other_divisions(): void
    {
        $akademikAdmin = User::factory()->divisionAdmin($this->akademik)->create();

        // Can create inside own division
        $this->actingAs($akademikAdmin)
            ->post(route('admin.services.store'), [
                'category_id' => $this->akademik->id,
                'card_title' => 'Kartu Akademik',
                'card_icon' => 'book-open',
                'card_col_span' => 1,
                'name' => 'Jadwal Yudisium Baru',
                'url' => 'https://example.com/yudisium',
                'link_type' => 'form',
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.services.index'));

        $this->assertDatabaseHas('services', [
            'name' => 'Jadwal Yudisium Baru',
            'category_id' => $this->akademik->id,
        ]);

        // Cannot create into another division
        $this->actingAs($akademikAdmin)
            ->post(route('admin.services.store'), [
                'category_id' => $this->perpus->id,
                'card_title' => 'Kartu Perpustakaan',
                'card_icon' => 'library',
                'card_col_span' => 1,
                'name' => 'Link Ilegal Perpus',
                'url' => 'https://example.com/ilegal',
                'link_type' => 'web',
                'is_active' => 1,
            ])
            ->assertForbidden();

        $this->assertDatabaseMissing('services', ['name' => 'Link Ilegal Perpus']);

        // Cannot edit, update, reassign, delete, or restore another division's service
        $this->actingAs($akademikAdmin)
            ->get(route('admin.services.edit', $this->perpusService))
            ->assertForbidden();

        $this->actingAs($akademikAdmin)
            ->put(route('admin.services.update', $this->perpusService), [
                'category_id' => $this->perpus->id,
                'card_title' => 'Diubah',
                'card_icon' => 'library',
                'card_col_span' => 1,
                'name' => 'Diubah Akademik',
                'url' => 'https://example.com/hack',
                'link_type' => 'web',
            ])
            ->assertForbidden();

        $this->actingAs($akademikAdmin)
            ->put(route('admin.services.update', $this->akademikService), [
                'category_id' => $this->perpus->id,
                'card_title' => 'Kartu Akademik',
                'card_icon' => 'book-open',
                'card_col_span' => 1,
                'name' => 'Dipindah Divisi',
                'url' => 'https://example.com/krs',
                'link_type' => 'web',
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('services', [
            'id' => $this->akademikService->id,
            'category_id' => $this->akademik->id,
        ]);

        $this->actingAs($akademikAdmin)
            ->delete(route('admin.services.destroy', $this->perpusService))
            ->assertForbidden();

        $this->assertNotSoftDeleted('services', ['id' => $this->perpusService->id]);

        $this->perpusService->delete();

        $this->actingAs($akademikAdmin)
            ->patch(route('admin.services.restore', $this->perpusService))
            ->assertForbidden();

        $this->assertSoftDeleted('services', ['id' => $this->perpusService->id]);
    }

    public function test_unassigned_division_admin_is_blocked_from_admin_services(): void
    {
        $unassigned = User::factory()->create([
            'role' => User::ROLE_DIVISION_ADMIN,
            'category_id' => null,
        ]);

        $this->actingAs($unassigned)
            ->get(route('admin.services.index'))
            ->assertForbidden();
    }

    public function test_division_admin_cannot_access_user_management_while_super_admin_can(): void
    {
        $akademikAdmin = User::factory()->divisionAdmin($this->akademik)->create();
        $superAdmin = User::factory()->superAdmin()->create();

        // Division admin blocked from all user management endpoints
        $this->actingAs($akademikAdmin)
            ->get(route('admin.users.index'))
            ->assertForbidden();

        $this->actingAs($akademikAdmin)
            ->post(route('admin.users.store'), [
                'name' => 'Hacker',
                'email' => 'hacker@utdi.ac.id',
                'role' => User::ROLE_SUPER_ADMIN,
                'password' => 'Password123!',
                'password_confirmation' => 'Password123!',
            ])
            ->assertForbidden();

        // Super admin can view all services & manage division accounts
        $this->actingAs($superAdmin)
            ->get(route('admin.services.index'))
            ->assertOk()
            ->assertSee('Portal KRS Akademik')
            ->assertSee('Katalog OPAC Perpus');

        $this->actingAs($superAdmin)
            ->post(route('admin.users.store'), [
                'name' => 'Staff Perpus 2',
                'email' => 'perpus2@utdi.ac.id',
                'role' => User::ROLE_DIVISION_ADMIN,
                'category_id' => $this->perpus->id,
                'password' => 'PerpusBaru2026!',
                'password_confirmation' => 'PerpusBaru2026!',
            ])
            ->assertRedirect(route('admin.users.index'));

        $created = User::where('email', 'perpus2@utdi.ac.id')->first();
        $this->assertNotNull($created);
        $this->assertSame(User::ROLE_DIVISION_ADMIN, $created->role);
        $this->assertSame($this->perpus->id, $created->category_id);
        $this->assertTrue(Hash::check('PerpusBaru2026!', $created->password));

        // Super admin can update account division
        $this->actingAs($superAdmin)
            ->put(route('admin.users.update', $created), [
                'name' => 'Staff Akademik 2',
                'email' => 'perpus2@utdi.ac.id',
                'role' => User::ROLE_DIVISION_ADMIN,
                'category_id' => $this->akademik->id,
            ])
            ->assertRedirect(route('admin.users.index'));

        $created->refresh();
        $this->assertSame($this->akademik->id, $created->category_id);

        // Super admin cannot delete themselves, but can delete other accounts
        $this->actingAs($superAdmin)
            ->delete(route('admin.users.destroy', $superAdmin))
            ->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', ['id' => $superAdmin->id]);

        $this->actingAs($superAdmin)
            ->delete(route('admin.users.destroy', $created))
            ->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseMissing('users', ['id' => $created->id]);
    }
}
