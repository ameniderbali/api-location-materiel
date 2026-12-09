<?php

use App\Models\Activite;
use App\Models\Famille;
use App\Models\Materiel;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

it('lists materiels', function () {
    $owner = User::factory()->create();
    $famille = Famille::factory()->create();
    Materiel::factory()->count(2)->for($owner)->for($famille)->create();

    $this->getJson('/api/materiels')
        ->assertOk()
        ->assertJsonStructure([
            'data' => [
                '*' => ['id', 'nom', 'description', 'prix_par_jour', 'quantite', 'date_achat', 'disponible', 'user', 'famille', 'activites', 'created_at', 'updated_at'],
            ],
            'links',
            'meta',
        ]);
});

it('filters materiels by famille slug', function () {
    $owner = User::factory()->create();
    $camping = Famille::factory()->create(['name' => 'Camping', 'slug' => 'camping']);
    $sport = Famille::factory()->create(['name' => 'Sport', 'slug' => 'sport']);

    $campingMateriel = Materiel::factory()->for($owner)->for($camping)->create();
    Materiel::factory()->for($owner)->for($sport)->create();

    $this->getJson('/api/materiels?famille=camping')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $campingMateriel->id);
});

it('rejects creation without token', function () {
    $famille = Famille::factory()->create();

    $this->postJson('/api/materiels', [
        'famille_id' => $famille->id,
        'nom' => 'Tente',
        'description' => 'Desc',
        'prix_par_jour' => 10,
        'quantite' => 1,
        'date_achat' => '2026-01-01',
        'disponible' => true,
    ])->assertUnauthorized();
});

it('forbids updating another user materiel', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $famille = Famille::factory()->create();
    $materiel = Materiel::factory()->for($owner)->for($famille)->create();

    Sanctum::actingAs($other);

    $this->putJson("/api/materiels/{$materiel->id}", [
        'famille_id' => $famille->id,
        'nom' => 'Hack',
        'description' => 'Desc',
        'prix_par_jour' => 10,
        'quantite' => 1,
        'date_achat' => '2026-01-01',
        'disponible' => true,
    ])->assertForbidden();
});

it('rejects invalid materiel creation', function () {
    Sanctum::actingAs(User::factory()->create());

    $this->postJson('/api/materiels', [])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['famille_id', 'nom', 'description', 'prix_par_jour', 'quantite', 'date_achat']);
});

it('creates a materiel with valid data', function () {
    $user = User::factory()->create();
    $famille = Famille::factory()->create();
    $activites = Activite::factory()->count(2)->create();

    Sanctum::actingAs($user);

    $payload = [
        'famille_id' => $famille->id,
        'nom' => 'Tente 2 places',
        'description' => 'Tente légère',
        'prix_par_jour' => 15,
        'quantite' => 3,
        'date_achat' => '2026-05-10',
        'disponible' => true,
        'activites' => $activites->pluck('id')->all(),
    ];

    $response = $this->postJson('/api/materiels', $payload)
        ->assertCreated()
        ->assertJsonPath('data.nom', 'Tente 2 places');

    $materielId = $response->json('data.id');

    $this->assertDatabaseHas('materiels', [
        'id' => $materielId,
        'user_id' => $user->id,
        'famille_id' => $famille->id,
        'nom' => 'Tente 2 places',
    ]);

    foreach ($activites as $activite) {
        $this->assertDatabaseHas('activite_materiel', [
            'materiel_id' => $materielId,
            'activite_id' => $activite->id,
        ]);
    }
});
