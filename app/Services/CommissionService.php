<?php

namespace App\Services;

/**
 * Layanan perhitungan komisi kapster dan ringkasan payroll.
 */
class CommissionService
{
    /**
     * Hitung komisi untuk satu item transaksi.
     */
    public static function calculate(float $servicePrice, float $defaultComm, ?float $override = null): float
    {
        if ($override !== null && $override >= 0) {
            return $override;
        }

        return $defaultComm;
    }

    /**
     * Hitung total komisi untuk daftar item transaksi.
     */
    public static function totalFromItems(array $items): float
    {
        return array_reduce($items, function (float $carry, array $item): float {
            return $carry + (float) ($item['barber_commission_amount'] ?? 0);
        }, 0.0);
    }

    /**
     * Hitung net pendapatan owner = omset kotor - total komisi kapster.
     */
    public static function ownerNet(float $grossRevenue, float $totalCommission): float
    {
        return max(0.0, $grossRevenue - $totalCommission);
    }

    /**
     * Hitung ringkasan komisi per kapster dari array detail transaksi.
     */
    public static function summarizeByBarber(array $details): array
    {
        $summary = [];
        foreach ($details as $d) {
            $bId = $d['barber_id'] ?? 0;
            if (!isset($summary[$bId])) {
                $summary[$bId] = [
                    'barber_id' => $bId,
                    'barber_name' => $d['barber_name'] ?? 'Unknown',
                    'service_count' => 0,
                    'gross_revenue' => 0.0,
                    'total_commission' => 0.0,
                ];
            }
            $summary[$bId]['service_count']++;
            $summary[$bId]['gross_revenue'] += (float) ($d['service_price'] ?? 0);
            $summary[$bId]['total_commission'] += (float) ($d['barber_commission_amount'] ?? 0);
        }

        return array_values($summary);
    }
}
