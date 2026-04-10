<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Politik', 'slug' => 'politik'],
            ['name' => 'Teknologi', 'slug' => 'teknologi'],
            ['name' => 'Olahraga', 'slug' => 'olahraga'],
            ['name' => 'Pendidikan', 'slug' => 'pendidikan'],
            ['name' => 'Ekonomi', 'slug' => 'ekonomi'],
            ['name' => 'Hiburan', 'slug' => 'hiburan'],
            ['name' => 'Kesehatan', 'slug' => 'kesehatan'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
