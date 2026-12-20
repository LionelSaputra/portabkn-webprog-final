<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Webinar', 'slug' => 'webinar', 'badge_color' => 'primary'],
            ['name' => 'Sosialisasi', 'slug' => 'sosialisasi', 'badge_color' => 'info'],
            ['name' => 'Pelatihan', 'slug' => 'pelatihan', 'badge_color' => 'success'],
            ['name' => 'Bimbingan Teknis', 'slug' => 'bimbingan-teknis', 'badge_color' => 'warning'],
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(['slug' => $cat['slug']], $cat);
        }
    }
}
