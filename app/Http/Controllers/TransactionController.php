<?php

namespace App\Http\Controllers;

use App\Models\Barber;
use App\Models\Service;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Services\CommissionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $trxId = $request->query('id');
        if ($trxId) {
            return $this->show((int) $trxId);
        }

        $limit = max(1, min(1000, (int) $request->query('limit', 50)));
        $date = $request->query('date');

        $query = DB::table('transactions as t')
            ->join('users as u', 't.cashier_id', '=', 'u.id')
            ->leftJoin('transaction_details as td', 't.id', '=', 'td.transaction_id')
            ->leftJoin('barbers as b', 'td.barber_id', '=', 'b.id')
            ->selectRaw("
                t.id,
                t.transaction_code,
                t.subtotal,
                t.discount_amount,
                t.total_amount,
                t.payment_method,
                t.notes,
                t.created_at,
                u.name as cashier_name,
                COUNT(td.id) as total_items,
                COALESCE(SUM(td.barber_commission_amount), 0) as total_commission,
                GROUP_CONCAT(DISTINCT b.name SEPARATOR ', ') as barbers_involved
            ")
            ->groupBy(
                't.id',
                't.transaction_code',
                't.subtotal',
                't.discount_amount',
                't.total_amount',
                't.payment_method',
                't.notes',
                't.created_at',
                'u.name'
            )
            ->orderByDesc('t.created_at')
            ->limit($limit);

        if ($date) {
            $query->whereDate('t.created_at', $date);
        }

        return $this->apiResponse(true, 'Data transaksi berhasil dimuat.', $query->get());
    }

    public function show(int $id): JsonResponse
    {
        $trx = Transaction::with(['cashier:id,name', 'details.service:id,name', 'details.barber:id,name'])->find($id);

        if (!$trx) {
            return $this->apiResponse(false, 'Transaksi tidak ditemukan.', null, 404);
        }

        $items = $trx->details->map(fn ($d) => [
            'id' => $d->id,
            'transaction_id' => $d->transaction_id,
            'service_id' => $d->service_id,
            'barber_id' => $d->barber_id,
            'service_price' => $d->service_price,
            'barber_commission_amount' => $d->barber_commission_amount,
            'service_name' => $d->service?->name ?? 'Layanan',
            'barber_name' => $d->barber?->name ?? 'Kapster',
        ]);

        return $this->apiResponse(true, 'Detail transaksi berhasil dimuat.', [
            'id' => $trx->id,
            'transaction_code' => $trx->transaction_code,
            'subtotal' => $trx->subtotal,
            'discount_amount' => $trx->discount_amount,
            'total_amount' => $trx->total_amount,
            'payment_method' => $trx->payment_method,
            'notes' => $trx->notes,
            'cashier_id' => $trx->cashier_id,
            'cashier_name' => $trx->cashier?->name ?? 'Kasir',
            'created_at' => $trx->created_at?->format('Y-m-d H:i:s'),
            'items' => $items,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $user = $request->user();
        $paymentMethod = in_array($request->input('payment_method'), ['cash', 'qris', 'transfer', 'debit'], true)
            ? $request->input('payment_method')
            : 'cash';
        $discountAmount = max(0, (float) $request->input('discount_amount', 0));
        $notes = trim((string) $request->input('notes', ''));
        $items = $request->input('items', []);

        if (empty($items) || !is_array($items)) {
            return $this->apiResponse(false, 'Harap pilih minimal satu layanan dan kapster.', null, 400);
        }

        try {
            $result = DB::transaction(function () use ($items, $discountAmount, $paymentMethod, $notes, $user) {
                $serviceIds = array_unique(array_filter(array_column($items, 'service_id')));
                $barberIds = array_unique(array_filter(array_column($items, 'barber_id')));

                $services = Service::whereIn('id', $serviceIds)->get()->keyBy('id');
                $barbers = Barber::whereIn('id', $barberIds)->get()->keyBy('id');

                $subtotal = 0.0;
                $preparedDetails = [];

                foreach ($items as $item) {
                    $sId = (int) ($item['service_id'] ?? 0);
                    $bId = (int) ($item['barber_id'] ?? 0);

                    if (!isset($services[$sId])) {
                        throw new \RuntimeException("Layanan dengan ID {$sId} tidak ditemukan.");
                    }

                    $service = $services[$sId];
                    $servicePrice = (float) $service->price;
                    $overrideComm = (isset($item['commission']) && is_numeric($item['commission']))
                        ? (float) $item['commission']
                        : null;
                    $commission = CommissionService::calculate($servicePrice, (float) $service->default_commission, $overrideComm);

                    $subtotal += $servicePrice;
                    $preparedDetails[] = [
                        'service_id' => $sId,
                        'service_name' => $service->name,
                        'barber_id' => $bId,
                        'barber_name' => $barbers[$bId]->name ?? 'Kapster',
                        'service_price' => $servicePrice,
                        'barber_commission_amount' => $commission,
                    ];
                }

                $totalAmount = max(0.0, $subtotal - $discountAmount);
                $trxCode = Transaction::generateUniqueCode();

                $trx = Transaction::create([
                    'transaction_code' => $trxCode,
                    'subtotal' => $subtotal,
                    'discount_amount' => $discountAmount,
                    'total_amount' => $totalAmount,
                    'payment_method' => $paymentMethod,
                    'notes' => $notes,
                    'cashier_id' => $user->id,
                ]);

                foreach ($preparedDetails as $detail) {
                    TransactionDetail::create([
                        'transaction_id' => $trx->id,
                        'service_id' => $detail['service_id'],
                        'barber_id' => $detail['barber_id'],
                        'service_price' => $detail['service_price'],
                        'barber_commission_amount' => $detail['barber_commission_amount'],
                    ]);
                }

                return [
                    'id' => $trx->id,
                    'transaction_code' => $trxCode,
                    'subtotal' => $subtotal,
                    'discount_amount' => $discountAmount,
                    'total_amount' => $totalAmount,
                    'payment_method' => $paymentMethod,
                    'notes' => $notes,
                    'cashier_name' => $user->name,
                    'created_at' => $trx->created_at?->format('Y-m-d H:i:s') ?? now()->format('Y-m-d H:i:s'),
                    'items' => $preparedDetails,
                ];
            });

            return $this->apiResponse(true, 'Transaksi berhasil disimpan!', $result, 201);
        } catch (\Throwable $e) {
            return $this->apiResponse(false, 'Gagal menyimpan transaksi: ' . $e->getMessage(), null, 500);
        }
    }
}
