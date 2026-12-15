<?php

namespace App\Services;

class PlantScoringService
{
    /**
     * Compute gross profit margin, net IDR profit, viability score (0-100), and recommendation.
     *
     * @param  array<string, mixed>  $data
     * @return array{estimated_margin_pct: float, estimated_net_profit_idr: int, viability_score: int, recommendation: string}
     */
    public function evaluate(array $data): array
    {
        $rate = max(1000, (int) ($data['exchange_rate_idr'] ?? 16000));
        $localAvg = (((int) ($data['local_price_min_idr'] ?? 0)) + ((int) ($data['local_price_max_idr'] ?? 0))) / 2;
        $globalAvgUsd = (((float) ($data['global_price_min_usd'] ?? 0)) + ((float) ($data['global_price_max_usd'] ?? 0))) / 2;
        $logistics = max(0, (int) ($data['estimated_logistics_idr'] ?? 120000));

        $revenueIdr = $globalAvgUsd * $rate;
        $totalCostIdr = $localAvg + $logistics;
        $netProfitIdr = (int) round($revenueIdr - $totalCostIdr);

        $marginPct = $revenueIdr > 0
            ? round((($revenueIdr - $totalCostIdr) / $revenueIdr) * 100, 2)
            : 0.0;
        $marginPct = max(-100.0, min(99.9, $marginPct));

        // 1. Margin component (max 35 pts)
        $marginScore = max(0.0, min(35.0, ($marginPct / 75.0) * 35.0));

        // 2. Demand & Google Trends component (max 25 pts)
        $trends = max(0, min(100, (int) ($data['google_trends_score'] ?? 50)));
        $trendBonus = match ($data['trend_direction'] ?? 'stable') {
            'surging' => 5,
            'growing' => 3,
            'stable' => 1,
            'seasonal' => 0,
            default => -4,
        };
        $demandScore = max(0.0, min(25.0, (($trends / 100.0) * 20.0) + $trendBonus));

        // 3. Keyword Competition component (max 15 pts)
        $competitionScore = match ($data['keyword_competition'] ?? 'medium') {
            'low' => 15.0,
            'medium' => 9.5,
            default => 4.0,
        };

        // 4. Local Stock Scarcity / Arbitrage Moat (max 15 pts)
        $scarcityScore = match ($data['local_stock_status'] ?? 'moderate') {
            'endemic_rare' => 15.0,
            'scarce' => 12.0,
            'moderate' => 8.0,
            default => 4.5,
        };

        // 5. Shipping Resilience (max 10 pts)
        $shippingScore = match ($data['shipping_resilience'] ?? 'medium') {
            'high' => 10.0,
            'medium' => 6.5,
            default => 2.5,
        };

        $viabilityScore = (int) max(0, min(100, round(
            $marginScore + $demandScore + $competitionScore + $scarcityScore + $shippingScore
        )));

        $recommendation = match (true) {
            $viabilityScore >= 72 && $marginPct >= 35 => 'strong_buy',
            $viabilityScore >= 48 && $marginPct >= 15 => 'watchlist',
            default => 'hold',
        };

        return [
            'estimated_margin_pct' => $marginPct,
            'estimated_net_profit_idr' => $netProfitIdr,
            'viability_score' => $viabilityScore,
            'recommendation' => $recommendation,
        ];
    }

    public static function defaultChecklist(): array
    {
        return [
            'phytosanitary_ready' => false,
            'tissue_culture_verified' => false,
            'root_medium_sterile' => false,
            'packaging_tested' => false,
        ];
    }
}
