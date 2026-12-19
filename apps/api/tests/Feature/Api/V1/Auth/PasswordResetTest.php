<?php

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;

beforeEach(function () {
    // Requests from the frontend origin get a session, like the real React app.
    $this->withHeader('Referer', 'http://localhost:5173');
});

it('sends a reset link that opens the frontend', function () {
    Notification::fake();
    $user = User::factory()->create(['email' => 'ana@example.com']);

    $this->postJson('/api/v1/forgot-password', ['email' => 'ana@example.com'])
        ->assertOk();

    Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use ($user) {
        $url = $notification->toMail($user)->actionUrl;

        return str_starts_with($url, 'http://localhost:5173/reset-password?token=');
    });
});

it('gives the same answer for an unknown e-mail', function () {
    Notification::fake();
    User::factory()->create(['email' => 'ana@example.com']);

    $known = $this->postJson('/api/v1/forgot-password', ['email' => 'ana@example.com'])->assertOk();
    $unknown = $this->postJson('/api/v1/forgot-password', ['email' => 'nobody@example.com'])->assertOk();

    expect($unknown->json('message'))->toBe($known->json('message'));
});

it('resets the password with a valid token', function () {
    $user = User::factory()->create(['email' => 'ana@example.com']);
    $token = Password::createToken($user);

    $this->postJson('/api/v1/reset-password', [
        'token' => $token,
        'email' => 'ana@example.com',
        'password' => 'newsecret123',
        'password_confirmation' => 'newsecret123',
    ])->assertOk();

    expect(Hash::check('newsecret123', $user->fresh()->password))->toBeTrue();
});

it('lets the user log in with the new password', function () {
    $user = User::factory()->create(['email' => 'ana@example.com']);
    $token = Password::createToken($user);

    $this->postJson('/api/v1/reset-password', [
        'token' => $token,
        'email' => 'ana@example.com',
        'password' => 'newsecret123',
        'password_confirmation' => 'newsecret123',
    ])->assertOk();

    $this->postJson('/api/v1/login', [
        'email' => 'ana@example.com',
        'password' => 'newsecret123',
    ])->assertOk();
});

it('rejects an invalid token', function () {
    $user = User::factory()->create(['email' => 'ana@example.com']);

    $this->postJson('/api/v1/reset-password', [
        'token' => 'invalid-token',
        'email' => 'ana@example.com',
        'password' => 'newsecret123',
        'password_confirmation' => 'newsecret123',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['email']);

    expect(Hash::check('password', $user->fresh()->password))->toBeTrue();
});

it('does not accept the same token twice', function () {
    $user = User::factory()->create(['email' => 'ana@example.com']);
    $token = Password::createToken($user);

    $data = [
        'token' => $token,
        'email' => 'ana@example.com',
        'password' => 'newsecret123',
        'password_confirmation' => 'newsecret123',
    ];

    $this->postJson('/api/v1/reset-password', $data)->assertOk();
    $this->postJson('/api/v1/reset-password', $data)->assertUnprocessable();
});

it('applies the password rules on reset', function () {
    $user = User::factory()->create(['email' => 'ana@example.com']);
    $token = Password::createToken($user);

    $this->postJson('/api/v1/reset-password', [
        'token' => $token,
        'email' => 'ana@example.com',
        'password' => 'short',
        'password_confirmation' => 'short',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['password']);
});
