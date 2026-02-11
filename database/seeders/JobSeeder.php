<?php

namespace Database\Seeders;

use App\Models\Job;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class JobSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first() ?? User::factory()->create(['is_admin' => true]);

        Job::create([
            'title' => 'Starszy Programista PHP',
            'content' => 'Szukamy starszego programisty PHP z doświadczeniem w Laravel.',
            'company_id' => 1,
            'salary' => 15000,
            'user_id' => $user->id,
            'location' => 'Warszawa',
        ])->categories()->attach([1]);

        Job::create([
            'title' => 'Projektant UI',
            'content' => 'Potrzebny kreatywny projektant UI do naszego zespołu projektowego.',
            'company_id' => 2,
            'salary' => 12000,
            'user_id' => $user->id,
            'location' => 'Kraków',
        ])->categories()->attach([2]);

        Job::create([
            'title' => 'Kierownik Marketingu',
            'content' => 'Doświadczony kierownik marketingu do prowadzenia naszych kampanii.',
            'company_id' => 3,
            'salary' => 14000,
            'user_id' => $user->id,
            'location' => 'Gdańsk',
        ])->categories()->attach([3]);

        Job::create([
            'title' => 'Kierownik Projektu',
            'content' => 'Kierownik projektu do nadzoru nad projektami oprogramowania.',
            'company_id' => 1,
            'salary' => 13000,
            'user_id' => $user->id,
            'location' => 'Wrocław',
        ])->categories()->attach([1, 4]);
    }
}
