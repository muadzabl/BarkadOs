<?php

namespace App\Http\Controllers;

use App\Models\StockLog;
use App\Models\StockProduct;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $search = trim((string) $request->query('search', ''));
        $query = StockProduct::orderBy('name');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        }

        return $this->apiResponse(true, 'Data stok berhasil dimuat.', $query->get());
    }

    public function store(Request $request): JsonResponse
    {
        $name = trim((string) $request->input('name', ''));
        if ($name === '') {
            return $this->apiResponse(false, 'Nama produk wajib diisi.', null, 400);
        }

        $product = StockProduct::create([
            'name' => $name,
            'category' => trim((string) $request->input('category', 'Umum')) ?: 'Umum',
            'stock_qty' => max(0, (int) $request->input('stock_qty', 0)),
            'min_stock' => max(0, (int) $request->input('min_stock', 5)),
            'buy_price' => max(0, (float) $request->input('buy_price', 0)),
            'sell_price' => max(0, (float) $request->input('sell_price', 0)),
            'unit' => trim((string) $request->input('unit', 'pcs')) ?: 'pcs',
        ]);

        return $this->apiResponse(true, 'Produk berhasil ditambahkan.', ['id' => $product->id], 201);
    }

    public function update(Request $request): JsonResponse
    {
        $id = (int) $request->input('id', 0);
        if (!$id) {
            return $this->apiResponse(false, 'ID produk tidak valid.', null, 400);
        }

        $product = StockProduct::find($id);
        if (!$product) {
            return $this->apiResponse(false, 'Produk tidak ditemukan.', null, 404);
        }

        if ($request->has('adjust_qty')) {
            $adjust = (int) $request->input('adjust_qty', 0);
            $note = trim((string) $request->input('note', ''));

            $product->update([
                'stock_qty' => max(0, $product->stock_qty + $adjust),
            ]);

            StockLog::create([
                'product_id' => $product->id,
                'change_qty' => $adjust,
                'note' => $note,
            ]);

            return $this->apiResponse(true, 'Stok berhasil diperbarui.');
        }

        if ($request->user()?->role !== 'owner') {
            return $this->apiResponse(false, 'Forbidden. Anda tidak memiliki akses ke fitur ini.', null, 403);
        }

        $name = trim((string) $request->input('name', ''));
        if ($name === '') {
            return $this->apiResponse(false, 'Nama produk wajib diisi.', null, 400);
        }

        $product->update([
            'name' => $name,
            'category' => trim((string) $request->input('category', 'Umum')) ?: 'Umum',
            'stock_qty' => max(0, (int) $request->input('stock_qty', 0)),
            'min_stock' => max(0, (int) $request->input('min_stock', 5)),
            'buy_price' => max(0, (float) $request->input('buy_price', 0)),
            'sell_price' => max(0, (float) $request->input('sell_price', 0)),
            'unit' => trim((string) $request->input('unit', 'pcs')) ?: 'pcs',
        ]);

        return $this->apiResponse(true, 'Produk berhasil diperbarui.');
    }

    public function destroy(Request $request): JsonResponse
    {
        $id = (int) ($request->input('id') ?? $request->query('id', 0));
        if (!$id) {
            return $this->apiResponse(false, 'ID tidak valid.', null, 400);
        }

        StockProduct::where('id', $id)->delete();

        return $this->apiResponse(true, 'Produk berhasil dihapus.');
    }
}
