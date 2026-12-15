<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PlantAnalysis extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'researcher_name',
        'common_name',
        'scientific_name',
        'category',
        'origin_region',
        'research_date',
        'care_difficulty',
        'shipping_resilience',
        'exchange_rate_idr',
        'local_price_min_idr',
        'local_price_max_idr',
        'global_price_min_usd',
        'global_price_max_usd',
        'estimated_logistics_idr',
        'estimated_margin_pct',
        'estimated_net_profit_idr',
        'primary_marketplace',
        'global_listing_url',
        'local_supplier_url',
        'google_trends_score',
        'trend_direction',
        'monthly_search_volume',
        'keyword_competition',
        'local_stock_status',
        'viability_score',
        'recommendation',
        'workflow_status',
        'is_watchlisted',
        'competitive_advantage',
        'risk_notes',
        'summary_analysis',
        'specimen_photo_path',
        'trend_chart_photo_path',
        'marketplace_proof_photo_path',
        'export_checklist',
    ];

    protected function casts(): array
    {
        return [
            'research_date' => 'date',
            'global_price_min_usd' => 'decimal:2',
            'global_price_max_usd' => 'decimal:2',
            'estimated_margin_pct' => 'decimal:2',
            'is_watchlisted' => 'boolean',
            'export_checklist' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function botanicalCategory(): BelongsTo
    {
        return $this->belongsTo(BotanicalCategory::class, 'category_id');
    }

    public function notes(): HasMany
    {
        return $this->hasMany(AnalysisNote::class)->latest();
    }

    public function sourcingBatches(): HasMany
    {
        return $this->hasMany(SourcingBatch::class)->latest();
    }

    public function getAverageLocalPriceIdrAttribute(): float
    {
        return ($this->local_price_min_idr + $this->local_price_max_idr) / 2;
    }

    public function getAverageGlobalPriceUsdAttribute(): float
    {
        return ((float) $this->global_price_min_usd + (float) $this->global_price_max_usd) / 2;
    }

    public function getAverageGlobalPriceIdrAttribute(): float
    {
        return $this->average_global_price_usd * ($this->exchange_rate_idr ?: 16000);
    }

    public function getRecommendationMetaAttribute(): array
    {
        return match ($this->recommendation) {
            'strong_buy' => [
                'label' => 'Prioritas Ekspor',
                'badge_class' => 'bg-emerald-100 text-emerald-900 border-emerald-300',
                'dot_class' => 'bg-emerald-600',
            ],
            'watchlist' => [
                'label' => 'Watchlist Riset',
                'badge_class' => 'bg-amber-100 text-amber-900 border-amber-300',
                'dot_class' => 'bg-amber-600',
            ],
            default => [
                'label' => 'Tahan / Marjin Tipis',
                'badge_class' => 'bg-rose-100 text-rose-900 border-rose-300',
                'dot_class' => 'bg-rose-600',
            ],
        };
    }

    public function getStockStatusLabelAttribute(): string
    {
        return match ($this->local_stock_status) {
            'endemic_rare' => 'Sangat Langka / Endemik',
            'scarce' => 'Langka (Terbatas)',
            'moderate' => 'Sedang (Stabil)',
            default => 'Melimpah (Mudah Ditemukan)',
        };
    }

    public function getTrendDirectionLabelAttribute(): string
    {
        return match ($this->trend_direction) {
            'surging' => 'Naik Tajam',
            'growing' => 'Bertumbuh',
            'stable' => 'Stabil',
            'seasonal' => 'Musiman',
            default => 'Menurun',
        };
    }

    public function getCompetitionLabelAttribute(): string
    {
        return match ($this->keyword_competition) {
            'low' => 'Kompetisi Rendah',
            'medium' => 'Kompetisi Sedang',
            default => 'Kompetisi Tinggi',
        };
    }

    public function getShippingLabelAttribute(): string
    {
        return match ($this->shipping_resilience) {
            'high' => 'Kuat (14+ hari)',
            'medium' => 'Sedang (7–14 hari)',
            default => 'Rentan (<7 hari)',
        };
    }

    public function getWorkflowLabelAttribute(): string
    {
        return match ($this->workflow_status) {
            'approved' => 'Disetujui Sourcing',
            'reviewed' => 'Sudah Direview',
            'archived' => 'Diarsipkan',
            default => 'Draft Riset',
        };
    }

    /**
     * 5-axis normalized scores (0-100) for the detail Radar Chart.
     */
    public function getRadarDimensionsAttribute(): array
    {
        $marginNorm = (int) max(0, min(100, round((float) $this->estimated_margin_pct)));
        $demandNorm = (int) max(0, min(100, $this->google_trends_score));
        $scarcityNorm = match ($this->local_stock_status) {
            'endemic_rare' => 95,
            'scarce' => 80,
            'moderate' => 55,
            default => 30,
        };
        $competitionNorm = match ($this->keyword_competition) {
            'low' => 92,
            'medium' => 64,
            default => 32,
        };
        $shippingNorm = match ($this->shipping_resilience) {
            'high' => 95,
            'medium' => 68,
            default => 35,
        };

        return [
            'Margin Profit' => $marginNorm,
            'Tren Permintaan' => $demandNorm,
            'Kelangkaan Lokal' => $scarcityNorm,
            'Peluang Kompetisi' => $competitionNorm,
            'Ketahanan Kirim' => $shippingNorm,
        ];
    }
}
