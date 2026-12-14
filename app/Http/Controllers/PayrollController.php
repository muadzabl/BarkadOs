<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PayrollController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $startDate = $request->query('start') ?? $request->query('start_date') ?? now()->startOfMonth()->toDateString();
        $endDate = $request->query('end') ?? $request->query('end_date') ?? now()->toDateString();
        $barberId = $request->filled('barber_id') ? (int) $request->query('barber_id') : null;

        $kapsterBarberIds = null;
        if ($user && $user->role === 'kapster') {
            $kapsterBarberIds = DB::table('barbers')
                ->where('id', (int) ($user->barber_id ?? 0))
                ->orWhere('name', $user->name)
                ->pluck('id')
                ->all();
        }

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
            ->whereExists(function ($sub) {
                $sub->select(DB::raw(1))
                    ->from('users')
                    ->where(function ($w) {
                        $w->whereColumn('users.name', 'b.name')
                            ->orWhereColumn('users.barber_id', 'b.id');
                    });
            })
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

        if ($kapsterBarberIds !== null) {
            $summaryQuery->whereIn('b.id', $kapsterBarberIds ?: [0]);
        } elseif ($barberId) {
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

        if ($kapsterBarberIds !== null) {
            $detailsQuery->whereIn('b.id', $kapsterBarberIds ?: [0]);
        } elseif ($barberId) {
            $detailsQuery->where('b.id', $barberId);
        }

        $details = $detailsQuery->get();
        $summaryRows = $summaryQuery->get();
        $totalAllServices = (int) $summaryRows->sum('service_count');

        $summary = $summaryRows->map(function ($row) use ($totalAllServices) {
            $totalCommission = (float) ($row->total_commission ?? 0);
            $grossRevenue = (float) ($row->gross_revenue ?? 0);
            $serviceCount = (int) ($row->service_count ?? 0);
            $kasDeduction = round($totalCommission * 0.05);
            $netCommission = $totalCommission - $kasDeduction;

            $row->kas_deduction = $kasDeduction;
            $row->net_commission = $netCommission;
            $row->performance_percentage = $totalAllServices > 0 ? round(($serviceCount / $totalAllServices) * 100, 1) : 0;
            $row->commission_rate_percentage = $grossRevenue > 0 ? round(($totalCommission / $grossRevenue) * 100, 1) : 0;

            return $row;
        });

        $ownerSummary = null;
        if ($user && $user->role === 'owner') {
            $txStats = DB::table('transactions')
                ->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate])
                ->selectRaw('COUNT(*) as total_customers, COALESCE(SUM(total_amount), 0) as total_gross_revenue')
                ->first();
            $totalGross = (float) ($txStats->total_gross_revenue ?? 0);
            $totalCommAll = (float) $summary->sum('total_commission');
            $totalKasAll = (float) $summary->sum('kas_deduction');

            $ownerSummary = [
                'total_customers' => (int) ($txStats->total_customers ?? 0),
                'total_gross_revenue' => $totalGross,
                'total_commission' => $totalCommAll,
                'total_kas_barber' => $totalKasAll,
                'total_net_owner' => $totalGross - $totalCommAll,
            ];
        }

        return $this->apiResponse(true, 'Data payroll & komisi berhasil dimuat.', [
            'filter' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
                'barber_id' => $barberId,
            ],
            'owner_summary' => $ownerSummary,
            'summary' => $summary,
            'details' => $details,
            'job_details' => $details,
        ]);
    }
}
