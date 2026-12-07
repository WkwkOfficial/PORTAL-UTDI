<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'slug' => 'akademik',
                'name' => 'Akademik',
                'description' => 'Pedoman perkuliahan, jadwal, akreditasi, yudisium & administrasi mahasiswa',
            ],
            [
                'slug' => 'perpustakaan',
                'name' => 'Perpustakaan',
                'description' => 'Website, katalog, repositori karya ilmiah & unggah laporan mahasiswa',
            ],
            [
                'slug' => 'upt-lab-sertifikasi',
                'name' => 'UPT Lab & Sertifikasi',
                'description' => 'Jadwal praktikum, peraturan lab, tes TOEFL & sertifikasi kompetensi',
            ],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['slug' => $category['slug']],
                [
                    'name' => $category['name'],
                    'description' => $category['description'],
                ]
            );
        }
    }
}
