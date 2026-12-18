<?php

use App\Models\User;

it('returns the authenticated user', function () {
    $user = User::factory()->create();

    $this->actingAs($user);

    $this->getJson('/api/v1/me')
        ->assertOk()
        ->assertJson([
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => 'user',
                'email_verified' => true,
            ],
        ])
        ->assertJsonMissingPath('data.password')
        ->assertJsonMissingPath('data.remember_token');
});

it('rejects guests', function () {
    $this->getJson('/api/v1/me')->assertUnauthorized();
});
