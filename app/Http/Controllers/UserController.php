<?php

namespace App\Http\Controllers;

use App\Models\Barber;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(): JsonResponse
    {
        $users = User::select('id', 'name', 'email', 'role', 'barber_id', 'created_at', 'updated_at')
            ->orderBy('role')
            ->orderBy('id')
            ->get();

        return $this->apiResponse(true, 'Data pengguna berhasil dimuat.', $users);
    }

    public function store(Request $request): JsonResponse
    {
        $name = trim((string) $request->input('name', ''));
        $email = trim((string) $request->input('email', ''));
        $password = trim((string) $request->input('password', ''));
        $role = $this->normalizeRole($request->input('role'));

        if ($name === '' || $email === '' || $password === '') {
            return $this->apiResponse(false, 'Nama, email, dan password wajib diisi.', null, 400);
        }

        if (User::where('email', $email)->exists()) {
            return $this->apiResponse(false, 'Email sudah terdaftar. Gunakan email lain.', null, 400);
        }

        $barber = Barber::firstOrCreate(['name' => $name], ['status' => 'active']);

        $user = User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'role' => $role,
            'barber_id' => $barber->id,
        ]);

        return $this->apiResponse(true, 'Pengguna baru berhasil ditambahkan.', [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'created_at' => $user->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $user->updated_at?->format('Y-m-d H:i:s'),
        ], 201);
    }

    public function update(Request $request): JsonResponse
    {
        $currentOwner = $request->user();
        $id = (int) $request->input('id', 0);
        $name = trim((string) $request->input('name', ''));
        $email = trim((string) $request->input('email', ''));
        $role = $this->normalizeRole($request->input('role'));
        $password = trim((string) $request->input('password', ''));

        if ($id <= 0 || $name === '' || $email === '') {
            return $this->apiResponse(false, 'Data pengguna tidak lengkap.', null, 400);
        }

        if (User::where('email', $email)->where('id', '!=', $id)->exists()) {
            return $this->apiResponse(false, 'Email sudah digunakan oleh akun lain.', null, 400);
        }

        $user = User::find($id);
        if (!$user) {
            return $this->apiResponse(false, 'Pengguna tidak ditemukan.', null, 404);
        }

        $payload = [
            'name' => $name,
            'email' => $email,
            'role' => $role,
        ];
        if ($password !== '') {
            $payload['password'] = Hash::make($password);
        }

        $user->update($payload);

        $isSelf = (int) $currentOwner->id === $id;

        return $this->apiResponse(true, 'Data pengguna berhasil diperbarui.', [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'updated_at' => $user->updated_at?->format('Y-m-d H:i:s'),
            'is_self' => $isSelf,
            'current_user' => $isSelf ? [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'barber_id' => $user->barber_id,
            ] : null,
        ]);
    }

    public function destroy(Request $request): JsonResponse
    {
        $currentOwner = $request->user();
        $id = (int) ($request->input('id') ?? $request->query('id', 0));

        if ($id <= 0) {
            return $this->apiResponse(false, 'ID pengguna tidak valid.', null, 400);
        }

        if ($id === (int) $currentOwner->id) {
            return $this->apiResponse(false, 'Anda tidak dapat menghapus akun Anda sendiri.', null, 400);
        }

        try {
            User::where('id', $id)->delete();
        } catch (\Illuminate\Database\QueryException $e) {
            return $this->apiResponse(
                false,
                'Pengguna tidak dapat dihapus karena masih memiliki riwayat transaksi atau log stok.',
                null,
                400
            );
        }

        return $this->apiResponse(true, 'Pengguna berhasil dihapus.');
    }

    private function normalizeRole(?string $inputRole): string
    {
        $r = strtolower(trim((string) $inputRole));
        if ($r === 'cashier') {
            return 'kasir';
        }
        if (in_array($r, ['owner', 'kasir', 'kapster'], true)) {
            return $r;
        }

        return 'kasir';
    }
}
