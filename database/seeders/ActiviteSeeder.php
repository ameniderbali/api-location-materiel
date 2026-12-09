<?php

namespace Database\Seeders;

use App\Models\Activite;
use Illuminate\Database\Seeder;

class ActiviteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Activite::factory()->createMany([
            ['name' => 'Randonnée', 'slug' => 'randonnee'],
            ['name' => 'Football', 'slug' => 'football'],
            ['name' => 'Basketball', 'slug' => 'basketball'],
            ['name' => 'Camping', 'slug' => 'camping'],
            ['name' => 'Natation', 'slug' => 'natation'],
        ]);
    }
}
