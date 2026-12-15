<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    public function attemptLogin(array $credentials): bool
    {
        return Auth::attempt($credentials);
    }

    public function getRedirectRouteForRole(?string $role): string
    {
        return $role === 'admin' ? 'admin.dashboard' : 'user.dashboard';
    }

    public function registerUser(array $data): User
    {
        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'role'     => 'user',
        ]);

        Auth::login($user);

        return $user;
    }

    public function logoutUser(): void
    {
        Auth::logout();
    }
}
