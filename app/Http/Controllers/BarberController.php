<?php

namespace App\Http\Controllers;

use App\Models\Barber;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BarberController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Barber::query()->whereExists(function ($sub) {
            $sub->select(DB::raw(1))
                ->from('users')
                ->where(function ($w) {
                    $w->whereColumn('users.name', 'barbers.name')
                        ->orWhereColumn('users.barber_id', 'barbers.id');
                });
        });
        if ($request->query('status') === 'active') {
            $query->where('status', 'active')->orderBy('name');
        } else {
            $query->orderBy('status')->orderBy('name');
        }

        return $this->apiResponse(true, 'Data kapster berhasil dimuat.', $query->get());
    }

    public function store(Request $request): JsonResponse
    {
        $name = trim((string) $request->input('name', ''));
        $phone = trim((string) $request->input('phone', ''));
        $status = in_array($request->input('status'), ['active', 'inactive', 'cuti'], true)
            ? $request->input('status')
            : 'active';

        if ($name === '') {
            return $this->apiResponse(false, 'Nama kapster wajib diisi.', null, 400);
        }

        $barber = Barber::create([
            'name' => $name,
            'phone' => $phone,
            'status' => $status,
        ]);

        return $this->apiResponse(true, 'Kapster berhasil ditambahkan.', $barber, 201);
    }

    public function update(Request $request): JsonResponse
    {
        $id = (int) $request->input('id', 0);
        $name = trim((string) $request->input('name', ''));
        $phone = trim((string) $request->input('phone', ''));
        $status = in_array($request->input('status'), ['active', 'inactive', 'cuti'], true)
            ? $request->input('status')
            : 'active';

        if ($id <= 0 || $name === '') {
            return $this->apiResponse(false, 'ID dan Nama kapster wajib diisi.', null, 400);
        }

        $barber = Barber::find($id);
        if (!$barber) {
            return $this->apiResponse(false, 'Kapster tidak ditemukan.', null, 404);
        }

        $barber->update([
            'name' => $name,
            'phone' => $phone,
            'status' => $status,
        ]);

        return $this->apiResponse(true, 'Data kapster berhasil diperbarui.');
    }

    public function destroy(Request $request): JsonResponse
    {
        $id = (int) ($request->input('id') ?? $request->query('id', 0));
        if ($id <= 0) {
            return $this->apiResponse(false, 'ID kapster tidak valid.', null, 400);
        }

        $barber = Barber::find($id);
        if (!$barber) {
            return $this->apiResponse(false, 'Kapster tidak ditemukan.', null, 404);
        }

        if ($barber->transactionDetails()->exists()) {
            $barber->update(['status' => 'inactive']);

            return $this->apiResponse(true, 'Kapster memiliki riwayat transaksi, status telah diubah menjadi non-aktif.');
        }

        $barber->delete();

        return $this->apiResponse(true, 'Kapster berhasil dihapus.');
    }
}
