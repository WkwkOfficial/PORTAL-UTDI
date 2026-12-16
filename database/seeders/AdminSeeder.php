<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->call(CategorySeeder::class);

        $defaultPassword = (string) config('portal.admin_default_password');

        if ($defaultPassword === '') {
            throw new RuntimeException(
                'ADMIN_DEFAULT_PASSWORD belum diisi. Set dulu di .env sebelum menjalankan seeder.'
            );
        }

        $accounts = [
            [
                'name' => 'Super Admin UTDI',
                'email' => 'admin@utdi.ac.id',
                'role' => User::ROLE_SUPER_ADMIN,
                'category_slug' => null,
            ],
            [
                'name' => 'Admin Akademik',
                'email' => 'akademik@utdi.ac.id',
                'role' => User::ROLE_DIVISION_ADMIN,
                'category_slug' => 'akademik',
            ],
            [
                'name' => 'Admin Perpustakaan',
                'email' => 'perpus@utdi.ac.id',
                'role' => User::ROLE_DIVISION_ADMIN,
                'category_slug' => 'perpustakaan',
            ],
            [
                'name' => 'Admin UPT Lab & Sertifikasi',
                'email' => 'uptlab@utdi.ac.id',
                'role' => User::ROLE_DIVISION_ADMIN,
                'category_slug' => 'upt-lab-sertifikasi',
            ],
        ];

        $categoriesBySlug = Category::all()->keyBy('slug');

        foreach ($accounts as $account) {
            $categoryId = $account['category_slug']
                ? $categoriesBySlug->get($account['category_slug'])?->id
                : null;

            User::firstOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => $defaultPassword,
                    'role' => $account['role'],
                    'category_id' => $categoryId,
                ]
            );
        }
    }
}
