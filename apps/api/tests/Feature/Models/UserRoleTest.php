<?php

use App\Enums\UserRole;
use App\Models\User;

it('gives new users the user role by default', function () {
    $user = User::create([
        'name' => 'Ana',
        'email' => 'ana@example.com',
        'password' => 'secret-password',
    ]);

    expect($user->role)->toBe(UserRole::User)
        ->and($user->fresh()->role)->toBe(UserRole::User);
});

it('does not allow the role to be mass assigned', function () {
    $user = User::create([
        'name' => 'Sneaky',
        'email' => 'sneaky@example.com',
        'password' => 'secret-password',
        'role' => 'admin',
    ]);

    expect($user->fresh()->role)->toBe(UserRole::User)
        ->and($user->isAdmin())->toBeFalse();
});

it('creates admins and organizations with factory states', function () {
    $admin = User::factory()->admin()->create();
    $organization = User::factory()->organization()->create();

    expect($admin->isAdmin())->toBeTrue()
        ->and($admin->isOrganization())->toBeFalse()
        ->and($organization->isOrganization())->toBeTrue()
        ->and($organization->isAdmin())->toBeFalse();
});

it('seeds one demo account for each role', function () {
    $this->seed();

    expect(User::where('email', 'admin@pawalert.test')->first()?->role)->toBe(UserRole::Admin)
        ->and(User::where('email', 'shelter@pawalert.test')->first()?->role)->toBe(UserRole::Organization)
        ->and(User::where('email', 'user@pawalert.test')->first()?->role)->toBe(UserRole::User);
});
