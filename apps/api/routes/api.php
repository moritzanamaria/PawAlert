<?php

use App\Http\Controllers\Api\V1\Auth\ForgotPasswordController;
use App\Http\Controllers\Api\V1\Auth\LoginController;
use App\Http\Controllers\Api\V1\Auth\LogoutController;
use App\Http\Controllers\Api\V1\Auth\MeController;
use App\Http\Controllers\Api\V1\Auth\RegisterController;
use App\Http\Controllers\Api\V1\Auth\ResendVerificationEmailController;
use App\Http\Controllers\Api\V1\Auth\ResetPasswordController;
use App\Http\Controllers\Api\V1\Auth\VerifyEmailController;
use App\Http\Controllers\Api\V1\HealthController;
use App\Http\Controllers\Api\V1\ReportTypeController;
use App\Http\Controllers\Api\V1\SpeciesController;
use App\Http\Controllers\Api\V1\TagController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.v1.')->group(function () {
    Route::get('/health', HealthController::class)->name('health');

    // Public lookup lists (species, report types, tags) used by forms and filters.
    Route::apiResource('species', SpeciesController::class)
        ->only(['index', 'show'])
        ->parameters(['species' => 'species']);
    Route::apiResource('report-types', ReportTypeController::class)->only(['index', 'show']);
    Route::apiResource('tags', TagController::class)->only(['index', 'show']);

    // Max 6 registration attempts per minute per IP address.
    Route::post('/register', RegisterController::class)
        ->middleware('throttle:6,1')
        ->name('register');

    // Failed logins are limited per e-mail and IP inside LoginRequest.
    Route::post('/login', LoginController::class)->name('login');

    Route::middleware('throttle:6,1')->group(function () {
        Route::post('/forgot-password', ForgotPasswordController::class)->name('password.email');
        Route::post('/reset-password', ResetPasswordController::class)->name('password.store');
    });

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/me', MeController::class)->name('me');
        Route::post('/logout', LogoutController::class)->name('logout');

        Route::post('/email/verification-notification', ResendVerificationEmailController::class)
            ->middleware('throttle:6,1')
            ->name('verification.send');

        // Only admins may change lookup lists (checked by policies in the controllers).
        Route::apiResource('species', SpeciesController::class)
            ->only(['store', 'update', 'destroy'])
            ->parameters(['species' => 'species']);
        Route::apiResource('report-types', ReportTypeController::class)->only(['store', 'update', 'destroy']);
        Route::apiResource('tags', TagController::class)->only(['store', 'update', 'destroy']);

    });
});

// Laravel's verification e-mail links to the route named "verification.verify",
// so this route keeps that exact name (outside the "api.v1." name prefix).
Route::get('/v1/email/verify/{id}/{hash}', VerifyEmailController::class)
    ->middleware(['signed', 'throttle:6,1'])
    ->name('verification.verify');
