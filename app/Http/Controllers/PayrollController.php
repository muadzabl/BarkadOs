<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PayrollController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $startDate = $request->query('start') ?? $request->query('start_date') ?? now()->startOfMonth()->toDateString();
        $endDate = $request->query('end') ?? $request->query('end_date') ?? now()->toDateString();
        $barberId = $request->filled('barber_id') ? (int) $request->query('barber_id') : null;

        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $startDate)) {
            $startDate = now()->startOfMonth()->toDateString();
        }
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $endDate)) {
            $endDate = now()->toDateString();
        }

        $subDetails = DB::table('transaction_details as td2')
            ->join('transactions as t2', 'td2.transaction_id', '=', 't2.id')
            ->whereBetween(DB::raw('DATE(t2.created_at)'), [$startDate, $endDate])
            ->select('td2.*');

        $summaryQuery = DB::table('barbers as b')
            ->leftJoinSub($subDetails, 'td', 'b.id', '=', 'td.barber_id')
            ->selectRaw('
                b.id,
                b.id as barber_id,
                b.name,
                b.name as barber_name,
                b.phone as barber_phone,
                b.status as barber_status,
                COUNT(td.id) as service_count,
                COUNT(td.id) as total_jobs,
                COALESCE(SUM(td.service_price), 0) as gross_revenue,
                COALESCE(SUM(td.service_price), 0) as total_gross_generated,
                COALESCE(SUM(td.barber_commission_amount), 0) as total_commission,
                COALESCE(SUM(td.barber_commission_amount), 0) as total_commission_earned
            ')
            ->groupBy('b.id', 'b.name', 'b.phone', 'b.status')
            ->orderByDesc('total_commission')
            ->orderByDesc('service_count');

        if ($barberId) {
            $summaryQuery->where('b.id', $barberId);
        } else {
            $summaryQuery->where('b.status', 'active');
        }

        $detailsQuery = DB::table('transaction_details as td')
            ->join('transactions as t', 'td.transaction_id', '=', 't.id')
            ->join('barbers as b', 'td.barber_id', '=', 'b.id')
            ->join('services as s', 'td.service_id', '=', 's.id')
            ->whereBetween(DB::raw('DATE(t.created_at)'), [$startDate, $endDate])
            ->select(
                'td.id',
                't.transaction_code',
                't.created_at',
                'b.name as barber_name',
                's.name as service_name',
                'td.service_price',
                'td.barber_commission_amount',
                'td.barber_commission_amount as commission_amount'
            )
            ->orderByDesc('t.created_at')
            ->orderByDesc('td.id');

        if ($barberId) {
            $detailsQuery->where('b.id', $barberId);
        }

        $details = $detailsQuery->get();

        return $this->apiResponse(true, 'Data payroll & komisi berhasil dimuat.', [
            'filter' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
                'barber_id' => $barberId,
            ],
            'summary' => $summaryQuery->get(),
            'details' => $details,
            'job_details' => $details,
        ]);
    }
}
