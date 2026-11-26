<?php
namespace App\Http\Services;

use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;


class LoginService
{
    public function login(string $username, string $password): bool
    {
        $credentials = [
            'email' => $username,
            'password' => $password,
        ];
        if (!Auth::attempt($credentials)) {
            throw ValidationException::withMessages([
                'email' => ['Thông tin đăng nhập không chính xác.'],
            ]);
        }
        request()->session()->regenerate();
        return true; // Placeholder return value
    }
}