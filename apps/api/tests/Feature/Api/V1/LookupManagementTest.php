<?php

use App\Enums\UserRole;
use App\Models\ReportType;
use App\Models\Species;
use App\Models\Tag;
use App\Models\User;

it('lets an admin create a species', function () {
    $this->actingAs(User::factory()->admin()->create())
        ->postJson('/api/v1/species', ['name' => 'Konj'])
        ->assertCreated()
        ->assertJsonPath('data.name', 'Konj');

    expect(Species::where('name', 'Konj')->exists())->toBeTrue();
});

it('requires login to change lookup lists', function () {
    $this->postJson('/api/v1/species', ['name' => 'Konj'])->assertUnauthorized();
});

it('forbids regular users and organizations from changing lookup lists', function (UserRole $role) {
    $user = User::factory()->create(['role' => $role]);

    $this->actingAs($user)
        ->postJson('/api/v1/tags', ['name' => 'Novo', 'color' => '#198754'])
        ->assertForbidden();
})->with([UserRole::User, UserRole::Organization]);

it('rejects a duplicate name', function () {
    Species::factory()->create(['name' => 'Pas']);

    $this->actingAs(User::factory()->admin()->create())
        ->postJson('/api/v1/species', ['name' => 'Pas'])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('name');
});

it('lets an admin rename a report type and keep its own name', function () {
    $type = ReportType::factory()->create(['name' => 'Nestanak']);
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->putJson("/api/v1/report-types/{$type->id}", ['name' => 'Nestanak', 'description' => 'Novi opis'])
        ->assertOk()
        ->assertJsonPath('data.description', 'Novi opis');
});

it('validates tag colours', function () {
    $this->actingAs(User::factory()->admin()->create())
        ->postJson('/api/v1/tags', ['name' => 'Novo', 'color' => 'zelena'])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('color');
});

it('gives a new tag white text by default', function () {
    $this->actingAs(User::factory()->admin()->create())
        ->postJson('/api/v1/tags', ['name' => 'Novo', 'color' => '#198754'])
        ->assertCreated()
        ->assertJsonPath('data.text_color', '#ffffff');
});

it('lets an admin delete a tag', function () {
    $tag = Tag::factory()->create();

    $this->actingAs(User::factory()->admin()->create())
        ->deleteJson("/api/v1/tags/{$tag->id}")
        ->assertNoContent();

    expect(Tag::find($tag->id))->toBeNull();
});
