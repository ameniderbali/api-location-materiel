<?php

namespace Database\Seeders;

use App\Models\Activite;
use App\Models\Famille;
use App\Models\Materiel;
use App\Models\User;
use Illuminate\Database\Seeder;

class MaterielSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();
        $familles = Famille::all();
        $activites = Activite::all();

        Materiel::factory(20)
            ->recycle($users)
            ->recycle($familles)
            ->create()
            ->each(function (Materiel $materiel) use ($activites): void {
                $materiel->activites()->attach(
                    $activites->random(fake()->numberBetween(1, 3))->pluck('id')
                );
            });
    }
}
