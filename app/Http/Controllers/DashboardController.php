<?php

namespace App\Http\Controllers;

use App\Services\CommissionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $today = now()->toDateString();
        $currentYear = now()->year;

        if ($user->role === 'kapster') {
            $barberIds = DB::table('barbers')
                ->where('id', (int) ($user->barber_id ?? 0))
                ->orWhere('name', $user->name)
                ->pluck('id')
                ->all();

            return $this->kapsterDashboard($barberIds, $today, (int) $currentYear);
        }

        return $this->fullDashboard($today, (int) $currentYear, $user);
    }

    private function kapsterDashboard(array $barberIds, string $today, int $currentYear): JsonResponse
    {
        if (empty($barberIds)) {
            return $this->apiResponse(false, 'Akun kapster belum terhubung ke data barber. Hubungi owner.', null, 403);
        }

        $myToday = DB::table('transaction_details as td')
            ->join('transactions as t', 'td.transaction_id', '=', 't.id')
            ->whereIn('td.barber_id', $barberIds)
            ->whereDate('t.created_at', $today)
            ->selectRaw('COUNT(td.id) as service_count, COALESCE(SUM(td.barber_commission_amount), 0) as my_commission, COALESCE(SUM(td.service_price), 0) as my_gross')
            ->first();

        $dailyData = DB::table('transaction_details as td')
            ->join('transactions as t', 'td.transaction_id', '=', 't.id')
            ->whereIn('td.barber_id', $barberIds)
            ->where('t.created_at', '>=', now()->subDays(13)->startOfDay())
            ->selectRaw("DATE(t.created_at) as period_key, DATE_FORMAT(t.created_at, '%d %b') as label, COUNT(td.id) as service_count, COALESCE(SUM(td.barber_commission_amount), 0) as my_commission")
            ->groupByRaw("DATE(t.created_at), DATE_FORMAT(t.created_at, '%d %b')")
            ->orderBy('period_key')
            ->get();

        $monthlyData = DB::table('transaction_details as td')
            ->join('transactions as t', 'td.transaction_id', '=', 't.id')
            ->whereIn('td.barber_id', $barberIds)
            ->whereYear('t.created_at', $currentYear)
            ->selectRaw("DATE_FORMAT(t.created_at, '%Y-%m') as period_key, DATE_FORMAT(t.created_at, '%b %Y') as label, COUNT(td.id) as service_count, COALESCE(SUM(td.barber_commission_amount), 0) as my_commission")
            ->groupByRaw("DATE_FORMAT(t.created_at, '%Y-%m'), DATE_FORMAT(t.created_at, '%b %Y')")
            ->orderBy('period_key')
            ->get();

        $yearlyData = DB::table('transaction_details as td')
            ->join('transactions as t', 'td.transaction_id', '=', 't.id')
            ->whereIn('td.barber_id', $barberIds)
            ->selectRaw('CAST(YEAR(t.created_at) AS CHAR) as period_key, CAST(YEAR(t.created_at) AS CHAR) as label, COUNT(td.id) as service_count, COALESCE(SUM(td.barber_commission_amount), 0) as my_commission')
            ->groupByRaw('YEAR(t.created_at), CAST(YEAR(t.created_at) AS CHAR)')
            ->orderBy('period_key')
            ->get();

        $myQueue = DB::table('queue as q')
            ->leftJoin('services as s', 'q.service_id', '=', 's.id')
            ->whereIn('q.barber_id', $barberIds)
            ->whereDate('q.created_at', $today)
            ->select('q.*', 's.name as service_name')
            ->orderBy('q.queue_number')
            ->get();

        return $this->apiResponse(true, 'Data kapster berhasil dimuat.', [
            'mode' => 'kapster',
            'summary' => [
                'today_service_count' => (int) ($myToday->service_count ?? 0),
                'today_my_commission' => (float) ($myToday->my_commission ?? 0),
                'today_my_gross' => (float) ($myToday->my_gross ?? 0),
            ],
            'my_queue' => $myQueue,
            'charts' => [
                'daily' => $dailyData,
                'monthly' => $monthlyData,
                'yearly' => $yearlyData,
            ],
        ]);
    }

    private function fullDashboard(string $today, int $currentYear, $user): JsonResponse
    {
        $todayStats = DB::table('transactions')
            ->whereDate('created_at', $today)
            ->selectRaw('COUNT(id) as total_customers, COALESCE(SUM(total_amount), 0) as total_revenue, COALESCE(SUM(discount_amount), 0) as total_discount')
            ->first();

        $commissionStats = DB::table('transaction_details as td')
            ->join('transactions as t', 'td.transaction_id', '=', 't.id')
            ->whereDate('t.created_at', $today)
            ->selectRaw('COALESCE(SUM(td.barber_commission_amount), 0) as total_barber_payout')
            ->first();

        $todayRevenue = (float) ($todayStats->total_revenue ?? 0);
        $todayCommission = (float) ($commissionStats->total_barber_payout ?? 0);
        $todayNetOwner = CommissionService::ownerNet($todayRevenue, $todayCommission);

        $payRows = DB::table('transactions')
            ->whereDate('created_at', $today)
            ->selectRaw('payment_method, COALESCE(SUM(total_amount), 0) as total')
            ->groupBy('payment_method')
            ->get();

        $payBreakdown = ['cash' => 0.0, 'qris' => 0.0, 'transfer' => 0.0, 'debit' => 0.0];
        foreach ($payRows as $p) {
            if (array_key_exists($p->payment_method, $payBreakdown)) {
                $payBreakdown[$p->payment_method] = (float) $p->total;
            }
        }

        $barberPerformances = DB::table('barbers as b')
            ->leftJoin(
                DB::raw('(SELECT td2.* FROM transaction_details td2 JOIN transactions t2 ON td2.transaction_id = t2.id WHERE DATE(t2.created_at) = "' . $today . '") as td'),
                'b.id',
                '=',
                'td.barber_id'
            )
            ->where('b.status', 'active')
            ->whereExists(function ($sub) {
                $sub->select(DB::raw(1))
                    ->from('users')
                    ->where(function ($w) {
                        $w->whereColumn('users.name', 'b.name')
                            ->orWhereColumn('users.barber_id', 'b.id');
                    });
            })
            ->selectRaw('b.id, b.name, COUNT(td.id) as service_count, COALESCE(SUM(td.barber_commission_amount), 0) as total_commission, COALESCE(SUM(td.service_price), 0) as gross_revenue')
            ->groupBy('b.id', 'b.name')
            ->orderByDesc('service_count')
            ->orderByDesc('total_commission')
            ->get();

        $commSub = DB::table('transaction_details')
            ->selectRaw('transaction_id, SUM(barber_commission_amount) as daily_comm')
            ->groupBy('transaction_id');

        $dailyRaw = DB::table('transactions as t')
            ->leftJoinSub($commSub, 'comm', 't.id', '=', 'comm.transaction_id')
            ->where('t.created_at', '>=', now()->subDays(13)->startOfDay())
            ->selectRaw("DATE(t.created_at) as period_key, DATE_FORMAT(t.created_at, '%d %b') as label, COUNT(t.id) as total_customers, COALESCE(SUM(t.total_amount), 0) as gross_revenue, COALESCE(SUM(comm.daily_comm), 0) as total_commission")
            ->groupByRaw("DATE(t.created_at), DATE_FORMAT(t.created_at, '%d %b')")
            ->orderBy('period_key')
            ->get();

        $monthlyRaw = DB::table('transactions as t')
            ->leftJoinSub($commSub, 'comm', 't.id', '=', 'comm.transaction_id')
            ->whereYear('t.created_at', $currentYear)
            ->selectRaw("DATE_FORMAT(t.created_at, '%Y-%m') as period_key, DATE_FORMAT(t.created_at, '%b %Y') as label, COUNT(t.id) as total_customers, COALESCE(SUM(t.total_amount), 0) as gross_revenue, COALESCE(SUM(comm.daily_comm), 0) as total_commission")
            ->groupByRaw("DATE_FORMAT(t.created_at, '%Y-%m'), DATE_FORMAT(t.created_at, '%b %Y')")
            ->orderBy('period_key')
            ->get();

        $yearlyRaw = DB::table('transactions as t')
            ->leftJoinSub($commSub, 'comm', 't.id', '=', 'comm.transaction_id')
            ->selectRaw('CAST(YEAR(t.created_at) AS CHAR) as period_key, CAST(YEAR(t.created_at) AS CHAR) as label, COUNT(t.id) as total_customers, COALESCE(SUM(t.total_amount), 0) as gross_revenue, COALESCE(SUM(comm.daily_comm), 0) as total_commission')
            ->groupByRaw('YEAR(t.created_at), CAST(YEAR(t.created_at) AS CHAR)')
            ->orderBy('period_key')
            ->get();

        $mapNet = fn ($rows) => $rows->map(function ($r) {
            $arr = (array) $r;
            $arr['net_owner'] = CommissionService::ownerNet((float) $r->gross_revenue, (float) $r->total_commission);

            return $arr;
        })->values();

        $myKapster = null;
        if ($user && $user->role === 'owner') {
            $ownerBarberIds = DB::table('barbers')
                ->where('id', (int) ($user->barber_id ?? 0))
                ->orWhere('name', $user->name)
                ->pluck('id')
                ->all();

            if (!empty($ownerBarberIds)) {
                $ownerStats = DB::table('transaction_details as td')
                    ->join('transactions as t', 'td.transaction_id', '=', 't.id')
                    ->whereIn('td.barber_id', $ownerBarberIds)
                    ->whereDate('t.created_at', $today)
                    ->selectRaw('COUNT(td.id) as service_count, COALESCE(SUM(td.barber_commission_amount), 0) as my_commission')
                    ->first();
                $myKapster = [
                    'service_count' => (int) ($ownerStats->service_count ?? 0),
                    'my_commission' => (float) ($ownerStats->my_commission ?? 0),
                ];
            } else {
                $myKapster = ['service_count' => 0, 'my_commission' => 0];
            }
        }

        return $this->apiResponse(true, 'Data dashboard berhasil dimuat.', [
            'mode' => 'full',
            'my_kapster' => $myKapster,
            'summary' => [
                'today_customers' => (int) ($todayStats->total_customers ?? 0),
                'today_gross_revenue' => $todayRevenue,
                'today_commission_payout' => $todayCommission,
                'today_net_owner' => $todayNetOwner,
                'today_discount' => (float) ($todayStats->total_discount ?? 0),
                'payment_breakdown' => $payBreakdown,
            ],
            'barber_performances' => $barberPerformances,
            'charts' => [
                'daily' => $mapNet($dailyRaw),
                'monthly' => $mapNet($monthlyRaw),
                'yearly' => $mapNet($yearlyRaw),
            ],
        ]);
    }
}
