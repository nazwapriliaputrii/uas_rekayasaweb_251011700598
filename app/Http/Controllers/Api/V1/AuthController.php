<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends ApiController
{
    public function login(Request $request)
    {
        $data = $request->validate(
            ['email' => ['required', 'email'], 'password' => ['required']],
            ['required' => ':attribute wajib diisi.', 'email' => 'Format email tidak valid.']
        );

        $user = User::where('email', $data['email'])->first();
        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return $this->fail('Email atau password salah.', 401);
        }

        return $this->ok([
            'token' => $user->createToken('api')->plainTextToken,
            'token_type' => 'Bearer',
            'user' => $this->profil($user),
        ], 'Login berhasil.');
    }

    public function me(Request $request)
    {
        return $this->ok($this->profil($request->user()), 'Profil pengguna.');
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return $this->ok(null, 'Logout berhasil.');
    }

    private function profil(User $user): array
    {
        return ['id' => $user->id, 'name' => $user->name, 'email' => $user->email, 'role' => $user->role];
    }
}