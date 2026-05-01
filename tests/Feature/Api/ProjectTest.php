<?php

use App\Models\User;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    Sanctum::actingAs($this->user);
});

test('un usuario puede listar sus proyectos', function () {
    Project::factory(3)->create(['user_id' => $this->user->id]);
    Project::factory(2)->create(); // Proyectos de otros usuarios

    $response = $this->getJson('/api/projects');

    $response->assertStatus(200)
        ->assertJsonCount(3, 'data');
});

test('un usuario puede crear un proyecto', function () {
    $response = $this->postJson('/api/projects', [
        'name' => 'Nuevo Proyecto',
        'description' => 'Descripción del proyecto',
        'color' => '#ff0000',
    ]);

    $response->assertStatus(201)
        ->assertJsonPath('data.name', 'Nuevo Proyecto');

    $this->assertDatabaseHas('projects', [
        'name' => 'Nuevo Proyecto',
        'user_id' => $this->user->id,
    ]);
});

test('un usuario no puede ver proyectos de otros', function () {
    $otherProject = Project::factory()->create();

    $response = $this->getJson("/api/projects/{$otherProject->id}");

    $response->assertStatus(403);
});

test('un usuario puede actualizar su proyecto', function () {
    $project = Project::factory()->create(['user_id' => $this->user->id]);

    $response = $this->putJson("/api/projects/{$project->id}", [
        'name' => 'Nombre Actualizado',
    ]);

    $response->assertStatus(200);
    $this->assertDatabaseHas('projects', ['id' => $project->id, 'name' => 'Nombre Actualizado']);
});

test('un usuario puede eliminar su proyecto', function () {
    $project = Project::factory()->create(['user_id' => $this->user->id]);

    $response = $this->deleteJson("/api/projects/{$project->id}");

    $response->assertStatus(200);
    $this->assertDatabaseMissing('projects', ['id' => $project->id]);
});
