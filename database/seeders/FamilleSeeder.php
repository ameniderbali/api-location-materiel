<?php

namespace Database\Seeders;

use App\Models\Famille;
use Illuminate\Database\Seeder;

class FamilleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Famille::factory()->createMany([
            ['name' => 'Camping', 'slug' => 'camping'],
            ['name' => 'Sport collectif', 'slug' => 'sport-collectif'],
            ['name' => 'Randonnée', 'slug' => 'randonnee'],
        ]);
    }
}
