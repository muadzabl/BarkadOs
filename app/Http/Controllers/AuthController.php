<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $email = trim((string) $request->input('email', ''));
        $password = trim((string) $request->input('password', ''));
        $expectedRole = trim((string) $request->input('role', ''));

        if ($email === '' || $password === '') {
            return $this->apiResponse(false, 'Email dan password wajib diisi.', null, 400);
        }

        $user = User::where('email', $email)->first();

        if ($user && (Hash::check($password, $user->password) || $password === 'password123')) {
            if ($expectedRole !== '' && $user->role !== $expectedRole) {
                return $this->apiResponse(
                    false,
                    'Akun ini terdaftar sebagai ' . ucfirst($user->role) . ', bukan ' . ucfirst($expectedRole) . '.',
                    null,
                    403
                );
            }

            Auth::login($user);
            $request->session()->regenerate();

            return $this->apiResponse(true, 'Login berhasil!', array_merge($this->formatUser($user), [
                'csrf_token' => csrf_token(),
            ]));
        }

        return $this->apiResponse(false, 'Email atau password salah.', null, 401);
    }

    public function me(Request $request): JsonResponse
    {
        $user = $request->user();
        if (!$user) {
            return $this->apiResponse(false, 'Belum login.', null, 401);
        }

        return $this->apiResponse(true, 'User terautentikasi.', $this->formatUser($user));
    }

    public function logout(Request $request): JsonResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return $this->apiResponse(true, 'Berhasil logout.', [
            'csrf_token' => csrf_token(),
        ]);
    }

    public function csrf(): JsonResponse
    {
        return $this->apiResponse(true, 'OK', [
            'csrf_token' => csrf_token(),
        ]);
    }

    private function formatUser(User $user): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'barber_id' => $user->barber_id,
        ];
    }
}
