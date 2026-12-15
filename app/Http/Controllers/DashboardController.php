<?php

namespace App\Http\Controllers;

use App\Models\AnalysisNote;
use App\Models\PlantAnalysis;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $analyses = PlantAnalysis::query()->latest('research_date')->latest('id')->get();

        $stats = [
            'total' => $analyses->count(),
            'strong_buy' => $analyses->where('recommendation', 'strong_buy')->count(),
            'watchlisted' => $analyses->where('is_watchlisted', true)->count(),
            'rare_count' => $analyses->whereIn('local_stock_status', ['scarce', 'endemic_rare'])->count(),
            'avg_viability' => $analyses->count() ? round($analyses->avg('viability_score'), 1) : 0,
            'avg_margin' => $analyses->count() ? round($analyses->avg('estimated_margin_pct'), 1) : 0,
        ];

        $topPicks = $analyses->sortByDesc('viability_score')->take(3)->values();
        $recentAnalyses = $analyses->take(6)->values();
        $recentNotes = AnalysisNote::with('plantAnalysis')->latest()->take(4)->get();

        // Kueri SQL Relasional (INNER JOIN + LEFT JOIN + GROUP BY + WHERE)
        $categoryChart = DB::table('plant_analyses as pa')
            ->join('botanical_categories as bc', 'bc.id', '=', 'pa.category_id')
            ->leftJoin('sourcing_batches as sb', 'sb.plant_analysis_id', '=', 'pa.id')
            ->where('pa.workflow_status', '!=', 'archived')
            ->groupBy('bc.id', 'bc.name')
            ->orderByDesc(DB::raw('AVG(pa.viability_score)'))
            ->select(
                'bc.name as category',
                DB::raw('COUNT(DISTINCT pa.id) as count'),
                DB::raw('ROUND(AVG(pa.viability_score), 1) as avg_score'),
                DB::raw('COALESCE(SUM(sb.target_qty), 0) as total_batch_qty')
            )
            ->get();

        if ($categoryChart->isEmpty()) {
            $categoryChart = $analyses
                ->groupBy('category')
                ->map(fn ($group, $cat) => [
                    'category' => $cat,
                    'count' => $group->count(),
                    'avg_score' => round($group->avg('viability_score'), 1),
                    'total_batch_qty' => 0,
                ])
                ->values();
        }

        $scatterPoints = $analyses->map(fn (PlantAnalysis $p) => [
            'id' => $p->id,
            'name' => $p->common_name,
            'category' => $p->category,
            'score' => (int) $p->viability_score,
            'margin' => (float) $p->estimated_margin_pct,
            'trends' => (int) $p->google_trends_score,
            'recommendation' => $p->recommendation,
            'url' => route('analyses.show', $p),
        ])->values();

        return view('dashboard', compact(
            'stats',
            'topPicks',
            'recentAnalyses',
            'recentNotes',
            'categoryChart',
            'scatterPoints'
        ));
    }
}
