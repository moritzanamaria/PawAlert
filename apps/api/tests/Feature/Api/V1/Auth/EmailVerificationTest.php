<?php

use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;

beforeEach(function () {
    // Requests from the frontend origin get a session, like the real React app.
    $this->withHeader('Referer', 'http://localhost:5173');
});

function verificationUrl(User $user, ?string $hash = null): string
{
    return URL::temporarySignedRoute('verification.verify', now()->addMinutes(60), [
        'id' => $user->id,
        'hash' => $hash ?? sha1($user->email),
    ]);
}

it('sends a verification e-mail after registration', function () {
    Notification::fake();

    $this->postJson('/api/v1/register', [
        'name' => 'Ana Horvat',
        'email' => 'ana@example.com',
        'password' => 'secret123',
        'password_confirmation' => 'secret123',
    ])->assertCreated();

    Notification::assertSentTo(User::where('email', 'ana@example.com')->firstOrFail(), VerifyEmail::class);
});

it('verifies the e-mail from a signed link and redirects to the frontend', function () {
    $user = User::factory()->unverified()->create();

    $this->get(verificationUrl($user))
        ->assertRedirect('http://localhost:5173/login?verified=1');

    expect($user->fresh()->hasVerifiedEmail())->toBeTrue();
});

it('rejects a link with a wrong hash', function () {
    $user = User::factory()->unverified()->create();

    $this->get(verificationUrl($user, sha1('someone-else@example.com')))->assertForbidden();

    expect($user->fresh()->hasVerifiedEmail())->toBeFalse();
});

it('rejects a link that was changed after signing', function () {
    $user = User::factory()->unverified()->create();
    $other = User::factory()->unverified()->create();

    $tamperedUrl = str_replace("/verify/{$user->id}/", "/verify/{$other->id}/", verificationUrl($user));

    $this->get($tamperedUrl)->assertForbidden();

    expect($other->fresh()->hasVerifiedEmail())->toBeFalse();
});

it('resends the verification e-mail to an unverified user', function () {
    Notification::fake();
    $user = User::factory()->unverified()->create();

    $this->actingAs($user)
        ->postJson('/api/v1/email/verification-notification')
        ->assertAccepted();

    Notification::assertSentTo($user, VerifyEmail::class);
});

it('does not resend to an already verified user', function () {
    Notification::fake();
    $user = User::factory()->create();

    $this->actingAs($user)
        ->postJson('/api/v1/email/verification-notification')
        ->assertOk();

    Notification::assertNothingSent();
});

it('does not let guests request a verification e-mail', function () {
    $this->postJson('/api/v1/email/verification-notification')->assertUnauthorized();
});
