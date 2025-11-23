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
     * Login
     *
     * Login using existing user credential
     */
    #[Group('Authentication')]
    public function login(LoginRequest $request)
    {
        $credentials = $request->all();
        $token = Auth::claims(['email' => $credentials['email']])->attempt($credentials);
        if (!$token) throw new NotAccept;
        User::where('email', $credentials['email'])->update(['last' => now()]);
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

    /**
     * Invalidate the JWT (logout)
     *
     * Meng-invalidasi token JWT sehingga tidak bisa dipakai lagi
     */
    #[Group('Authentication')]
    public function logout()
    {
        Auth::logout(true);

        return $this->success(null, 'Success logout');
    }

    /**
     * Get JWT refreshed token
     *
     * Mendapatkan refresh token apabila token JWT sudah expired (max 2 jam setelah login pertama)
     */
    #[Group('Authentication')]
    public function refresh()
    {
        $token = Auth::refresh();

        return $this->success([
            'token' => $token,
            'expiresIn' => now()
                ->addMinutes(Auth::factory()->getTTL())
                ->setTimezone(config('app.timezone'))
                ->toIso8601String(),
        ]);
    }
}
