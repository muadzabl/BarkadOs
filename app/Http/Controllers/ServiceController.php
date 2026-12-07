<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Service::query();
        if ($request->query('active_only') === '1') {
            $query->where('is_active', 1)->orderBy('name');
        } else {
            $query->orderByDesc('is_active')->orderBy('name');
        }

        return $this->apiResponse(true, 'Data layanan berhasil dimuat.', $query->get());
    }

    public function store(Request $request): JsonResponse
    {
        $name = trim((string) $request->input('name', ''));
        $price = (float) $request->input('price', 0);
        $commission = (float) $request->input('default_commission', 0);
        $isActive = (int) $request->input('is_active', 1);

        if ($name === '' || $price <= 0) {
            return $this->apiResponse(false, 'Nama layanan dan harga valid wajib diisi.', null, 400);
        }

        $service = Service::create([
            'name' => $name,
            'price' => $price,
            'default_commission' => $commission,
            'is_active' => $isActive,
        ]);

        return $this->apiResponse(true, 'Layanan baru berhasil ditambahkan.', $service, 201);
    }

    public function update(Request $request): JsonResponse
    {
        $id = (int) $request->input('id', 0);
        $name = trim((string) $request->input('name', ''));
        $price = (float) $request->input('price', 0);
        $commission = (float) $request->input('default_commission', 0);
        $isActive = (int) $request->input('is_active', 1);

        if ($id <= 0 || $name === '' || $price <= 0) {
            return $this->apiResponse(false, 'ID, nama layanan, dan harga valid wajib diisi.', null, 400);
        }

        $service = Service::find($id);
        if (!$service) {
            return $this->apiResponse(false, 'Layanan tidak ditemukan.', null, 404);
        }

        $service->update([
            'name' => $name,
            'price' => $price,
            'default_commission' => $commission,
            'is_active' => $isActive,
        ]);

        return $this->apiResponse(true, 'Layanan & tarif komisi berhasil diperbarui.');
    }

    public function destroy(Request $request): JsonResponse
    {
        $id = (int) ($request->input('id') ?? $request->query('id', 0));
        if ($id <= 0) {
            return $this->apiResponse(false, 'ID layanan tidak valid.', null, 400);
        }

        $service = Service::find($id);
        if (!$service) {
            return $this->apiResponse(false, 'Layanan tidak ditemukan.', null, 404);
        }

        if ($service->transactionDetails()->exists()) {
            $service->update(['is_active' => 0]);

            return $this->apiResponse(true, 'Layanan memiliki riwayat transaksi, status telah dinonaktifkan.');
        }

        $service->delete();

        return $this->apiResponse(true, 'Layanan berhasil dihapus.');
    }
}
