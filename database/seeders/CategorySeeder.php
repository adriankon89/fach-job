<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::create([
            'name' => 'Rozwój oprogramowania',
            'description' => 'Oferty pracy związane z rozwojem oprogramowania',
        ]);

        Category::create([
            'name' => 'Projektowanie',
            'description' => 'Oferty pracy w projektowaniu UI/UX i grafice',
        ]);

        Category::create([
            'name' => 'Marketing',
            'description' => 'Oferty pracy w marketingu i sprzedaży',
        ]);

        Category::create([
            'name' => 'Zarządzanie',
            'description' => 'Role kierownicze i zarządzania',
        ]);
    }
}
