<?php

use App\Models\User;

beforeEach(function () {
    // Requests from the frontend origin get a session, like the real React app.
    $this->withHeader('Referer', 'http://localhost:5173');
});

it('logs in with valid credentials', function () {
    $user = User::factory()->create(['email' => 'ana@example.com']);

    $this->postJson('/api/v1/login', [
        'email' => 'ana@example.com',
        'password' => 'password',
    ])
        ->assertOk()
        ->assertJsonPath('data.email', 'ana@example.com');

    $this->assertAuthenticatedAs($user);
});

it('accepts the e-mail in any letter case', function () {
    User::factory()->create(['email' => 'ana@example.com']);

    $this->postJson('/api/v1/login', [
        'email' => ' ANA@Example.com',
        'password' => 'password',
    ])->assertOk();
});

it('rejects a wrong password with the same message as an unknown e-mail', function () {
    User::factory()->create(['email' => 'ana@example.com']);

    $wrongPassword = $this->postJson('/api/v1/login', [
        'email' => 'ana@example.com',
        'password' => 'wrong-password',
    ])->assertUnprocessable();

    $unknownEmail = $this->postJson('/api/v1/login', [
        'email' => 'nobody@example.com',
        'password' => 'wrong-password',
    ])->assertUnprocessable();

    expect($wrongPassword->json('errors.email'))->toBe($unknownEmail->json('errors.email'));
    $this->assertGuest('web');
});

it('locks the login after 5 failed attempts', function () {
    User::factory()->create(['email' => 'ana@example.com']);

    foreach (range(1, 5) as $attempt) {
        $this->postJson('/api/v1/login', [
            'email' => 'ana@example.com',
            'password' => 'wrong-password',
        ])->assertUnprocessable();
    }

    // Even the correct password is refused while the lockout lasts.
    $this->postJson('/api/v1/login', [
        'email' => 'ana@example.com',
        'password' => 'password',
    ])->assertTooManyRequests();

    $this->assertGuest('web');
});

it('logs the user out', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->postJson('/api/v1/logout')
        ->assertNoContent();

    $this->assertGuest('web');
});

it('does not let guests log out', function () {
    $this->postJson('/api/v1/logout')->assertUnauthorized();
});
