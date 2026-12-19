<?php

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Event;

beforeEach(function () {
    // Requests from the frontend origin get a session, like the real React app.
    $this->withHeader('Referer', 'http://localhost:5173');
});

function registrationData(array $overrides = []): array
{
    return array_merge([
        'name' => 'Ana Horvat',
        'email' => 'ana@example.com',
        'password' => 'secret123',
        'password_confirmation' => 'secret123',
    ], $overrides);
}

it('registers a new user and logs them in', function () {
    Event::fake([Registered::class]);

    $this->postJson('/api/v1/register', registrationData())
        ->assertCreated()
        ->assertJsonPath('data.email', 'ana@example.com')
        ->assertJsonPath('data.role', 'user')
        ->assertJsonMissingPath('data.password');

    $user = User::where('email', 'ana@example.com')->firstOrFail();

    $this->assertAuthenticatedAs($user);
    Event::assertDispatched(Registered::class);
});

it('stores the e-mail in lowercase', function () {
    $this->postJson('/api/v1/register', registrationData(['email' => ' Ana@Example.COM ']))
        ->assertCreated();

    expect(User::where('email', 'ana@example.com')->exists())->toBeTrue();
});

it('ignores a role sent by the client', function () {
    $this->postJson('/api/v1/register', registrationData(['role' => 'admin']))
        ->assertCreated()
        ->assertJsonPath('data.role', 'user');

    expect(User::first()?->role)->toBe(UserRole::User);
});

it('requires name, e-mail and password', function () {
    $this->postJson('/api/v1/register', [])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['name', 'email', 'password']);
});

it('rejects an e-mail that is already registered', function () {
    User::factory()->create(['email' => 'ana@example.com']);

    $this->postJson('/api/v1/register', registrationData())
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['email']);
});

it('rejects weak or unconfirmed passwords', function (array $passwords) {
    $this->postJson('/api/v1/register', registrationData($passwords))
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['password']);
})->with([
    'too short' => [['password' => 'abc12', 'password_confirmation' => 'abc12']],
    'no numbers' => [['password' => 'onlyletters', 'password_confirmation' => 'onlyletters']],
    'not confirmed' => [['password' => 'secret123', 'password_confirmation' => 'different123']],
]);

it('limits registration attempts', function () {
    foreach (range(1, 6) as $attempt) {
        $this->postJson('/api/v1/register', []);
    }

    $this->postJson('/api/v1/register', [])->assertTooManyRequests();
});
