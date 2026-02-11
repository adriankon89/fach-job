<?php

namespace Database\Seeders;

use App\Models\Company;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{
    public function run(): void
    {
        Company::create([
            'name' => 'TechCorp',
            'description' => 'Leading technology company',
            'website' => 'https://techcorp.com',
        ]);

        Company::create([
            'name' => 'DevStudio',
            'description' => 'Software development studio',
            'website' => 'https://devstudio.com',
        ]);

        Company::create([
            'name' => 'Innovate Ltd',
            'description' => 'Innovation and research',
            'website' => 'https://innovate.com',
        ]);
    }
}
