<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_populates_reference_data_and_admin_accounts(): void
    {
        $this->seed();

        $this->assertDatabaseHas('categories', ['slug' => 'akademik']);
        $this->assertDatabaseHas('categories', ['slug' => 'perpustakaan']);
        $this->assertDatabaseHas('users', [
            'email' => 'admin@utdi.ac.id',
            'role' => User::ROLE_SUPER_ADMIN,
        ]);
        $this->assertGreaterThan(0, Service::count());
        $this->assertGreaterThan(0, Category::count());
    }
}
