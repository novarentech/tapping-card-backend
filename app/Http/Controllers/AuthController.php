<?php

namespace App\Http\Controllers;

use App\Exceptions\NotAccept;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Traits\ApiResponder;
use Dedoc\Scramble\Attributes\Group;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    use ApiResponder;

    /**
     * Register
     *
     * Register new user
     */
    #[Group('Authentication')]
    public function register(RegisterRequest $request)
    {
        $user = User::create($request->all());
        return $this->created(new UserResource($user), 'Success to register');
    }

    /**
     * Login
     *
     * Login using existing user credential
     */
    #[Group('Authentication')]
    public function login(LoginRequest $request)
    {
        $credentials = $request->all();
        $token = Auth::attempt($credentials);
        if (!$token) throw new NotAccept;
        return $this->success([
            'token' => $token,
            'expiresIn' => now()
                ->addMinutes(Auth::factory()->getTTL())
                ->setTimezone(config('app.timezone')),
        ]);
    }

    /**
     * User Profile
     *
     * Get logged in user profile
     */
    #[Group('User')]
    public function profile()
    {
        return $this->success(new UserResource(Auth::user()));
    }
}
