<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'IPL',           'slug' => 'ipl',           'color' => '#D4AF37'],
            ['name' => 'PSL',           'slug' => 'psl',           'color' => '#60CFFF'],
            ['name' => 'International', 'slug' => 'international', 'color' => '#FF6B6B'],
            ['name' => 'Analysis',      'slug' => 'analysis',      'color' => '#A78BFA'],
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(['slug' => $cat['slug']], $cat);
        }
    }
}
