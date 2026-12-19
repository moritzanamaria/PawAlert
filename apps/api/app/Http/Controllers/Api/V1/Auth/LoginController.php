<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Resources\UserResource;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * Log the user in with e-mail and password.
     */
    public function __invoke(LoginRequest $request): UserResource
    {
        $request->authenticate();

        // A new session ID after login prevents session fixation attacks.
        if ($request->hasSession()) {
            $request->session()->regenerate();
        }

        return new UserResource(Auth::guard('web')->user());
    }
}
