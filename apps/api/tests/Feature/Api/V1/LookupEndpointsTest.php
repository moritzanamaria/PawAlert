<?php

use App\Models\ReportType;
use App\Models\Species;
use App\Models\Tag;

it('lists species sorted by name for guests', function () {
    Species::factory()->create(['name' => 'Zec']);
    Species::factory()->create(['name' => 'Mačka']);
    Species::factory()->create(['name' => 'Pas']);

    $this->getJson('/api/v1/species')
        ->assertOk()
        ->assertJsonCount(3, 'data')
        ->assertJsonPath('data.0.name', 'Mačka')
        ->assertJsonPath('data.2.name', 'Zec')
        ->assertJsonStructure(['data' => [['id', 'name']]]);
});

it('lists report types with a description', function () {
    ReportType::factory()->create(['name' => 'Nestanak', 'description' => 'Vlasnik traži ljubimca.']);

    $this->getJson('/api/v1/report-types')
        ->assertOk()
        ->assertJsonPath('data.0.name', 'Nestanak')
        ->assertJsonPath('data.0.description', 'Vlasnik traži ljubimca.');
});

it('lists tags with their colours', function () {
    Tag::factory()->create(['name' => 'Miran', 'color' => '#198754', 'text_color' => '#ffffff']);

    $this->getJson('/api/v1/tags')
        ->assertOk()
        ->assertJsonPath('data.0.color', '#198754')
        ->assertJsonPath('data.0.text_color', '#ffffff');
});

it('shows a single lookup item', function () {
    $species = Species::factory()->create(['name' => 'Pas']);

    $this->getJson("/api/v1/species/{$species->id}")
        ->assertOk()
        ->assertJsonPath('data.name', 'Pas');
});

it('returns 404 for an unknown lookup item', function () {
    $this->getJson('/api/v1/tags/999')->assertNotFound();
});
