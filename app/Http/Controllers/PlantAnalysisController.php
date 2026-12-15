<?php

namespace App\Http\Controllers;

use App\Models\AnalysisNote;
use App\Models\BotanicalCategory;
use App\Models\PlantAnalysis;
use App\Models\SourcingBatch;
use App\Services\PlantScoringService;
use Illuminate\Support\Str;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PlantAnalysisController extends Controller
{
    public const CATEGORIES = [
        'Aroid',
        'Variegata',
        'Anthurium',
        'Hoya',
        'Caudex & Succulent',
        'Orchid',
        'Fern & Moss',
        'Carnivorous',
    ];

    public const MARKETPLACES = [
        'Etsy',
        'Palmstreet',
        'eBay',
        'PlantStory',
        'Shopify Direct',
    ];

    public function __construct(private readonly PlantScoringService $scorer)
    {
    }

    public function index(Request $request): View
    {
        $query = $this->applyFilters(PlantAnalysis::query(), $request);

        $sort = $request->string('sort')->toString() ?: 'score_desc';
        match ($sort) {
            'margin_desc' => $query->orderByDesc('estimated_margin_pct'),
            'newest' => $query->orderByDesc('research_date')->orderByDesc('id'),
            'name_asc' => $query->orderBy('common_name'),
            default => $query->orderByDesc('viability_score')->orderByDesc('id'),
        };

        $analyses = $query->paginate(9)->withQueryString();
        $viewMode = $request->string('view')->toString() === 'table' ? 'table' : 'grid';

        return view('analyses.index', [
            'analyses' => $analyses,
            'categories' => self::CATEGORIES,
            'viewMode' => $viewMode,
            'filters' => $request->only(['q', 'category', 'recommendation', 'stock', 'status', 'watchlisted', 'sort', 'view']),
        ]);
    }

    public function create(): View
    {
        return view('analyses.create', [
            'categories' => self::CATEGORIES,
            'marketplaces' => self::MARKETPLACES,
            'analysis' => new PlantAnalysis([
                'researcher_name' => Auth::user()?->name ?? '',
                'research_date' => now()->toDateString(),
                'exchange_rate_idr' => 16000,
                'estimated_logistics_idr' => 140000,
                'google_trends_score' => 70,
                'trend_direction' => 'growing',
                'keyword_competition' => 'low',
                'local_stock_status' => 'scarce',
                'shipping_resilience' => 'medium',
                'care_difficulty' => 'sedang',
                'primary_marketplace' => 'Etsy',
                'workflow_status' => 'reviewed',
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePayload($request);

        $mediaPaths = $this->handleMediaUploads($request);
        $metrics = $this->scorer->evaluate($validated);
        $categoryId = $this->resolveCategoryId($validated['category']);

        $analysis = PlantAnalysis::create(array_merge(
            $validated,
            $mediaPaths,
            $metrics,
            [
                'user_id' => Auth::id(),
                'category_id' => $categoryId,
                'is_watchlisted' => $request->boolean('is_watchlisted'),
                'export_checklist' => PlantScoringService::defaultChecklist(),
            ]
        ));

        return redirect()
            ->route('analyses.show', $analysis)
            ->with('success', "Analisis \"{$analysis->common_name}\" berhasil disimpan dengan Viability Score {$analysis->viability_score}/100.");
    }

    public function show(PlantAnalysis $plantAnalysis): View
    {
        $plantAnalysis->load('notes', 'sourcingBatches', 'botanicalCategory', 'user');

        return view('analyses.show', [
            'analysis' => $plantAnalysis,
            'radarDimensions' => $plantAnalysis->radar_dimensions,
        ]);
    }

    public function edit(PlantAnalysis $plantAnalysis): View
    {
        return view('analyses.edit', [
            'analysis' => $plantAnalysis,
            'categories' => self::CATEGORIES,
            'marketplaces' => self::MARKETPLACES,
        ]);
    }

    public function update(Request $request, PlantAnalysis $plantAnalysis): RedirectResponse
    {
        $validated = $this->validatePayload($request);
        $mediaPaths = $this->handleMediaUploads($request, $plantAnalysis);
        $metrics = $this->scorer->evaluate($validated);
        $categoryId = $this->resolveCategoryId($validated['category']);

        $plantAnalysis->update(array_merge(
            $validated,
            $mediaPaths,
            $metrics,
            [
                'category_id' => $categoryId,
                'is_watchlisted' => $request->boolean('is_watchlisted'),
            ]
        ));

        return redirect()
            ->route('analyses.show', $plantAnalysis)
            ->with('success', "Data analisis \"{$plantAnalysis->common_name}\" berhasil diperbarui.");
    }

    public function destroy(PlantAnalysis $plantAnalysis): RedirectResponse
    {
        foreach (['specimen_photo_path', 'trend_chart_photo_path', 'marketplace_proof_photo_path'] as $field) {
            if ($plantAnalysis->{$field}) {
                Storage::disk('public')->delete($plantAnalysis->{$field});
            }
        }

        $name = $plantAnalysis->common_name;
        $plantAnalysis->delete();

        return redirect()
            ->route('analyses.index')
            ->with('success', "Analisis \"{$name}\" telah dihapus dari katalog.");
    }

    public function toggleWatchlist(PlantAnalysis $plantAnalysis): RedirectResponse
    {
        $plantAnalysis->update([
            'is_watchlisted' => ! $plantAnalysis->is_watchlisted,
        ]);

        $msg = $plantAnalysis->is_watchlisted
            ? "\"{$plantAnalysis->common_name}\" ditambahkan ke Watchlist Prioritas."
            : "\"{$plantAnalysis->common_name}\" dilepas dari Watchlist Prioritas.";

        return back()->with('success', $msg);
    }

    public function updateChecklist(Request $request, PlantAnalysis $plantAnalysis): RedirectResponse
    {
        $validated = $request->validate([
            'workflow_status' => ['required', 'in:draft,reviewed,approved,archived'],
            'checklist' => ['nullable', 'array'],
        ]);

        $keys = array_keys(PlantScoringService::defaultChecklist());
        $checklist = [];
        foreach ($keys as $key) {
            $checklist[$key] = isset($validated['checklist'][$key]);
        }

        $plantAnalysis->update([
            'workflow_status' => $validated['workflow_status'],
            'export_checklist' => $checklist,
        ]);

        return back()->with('success', 'Status review & checklist kesiapan ekspor diperbarui.');
    }

    public function storeNote(Request $request, PlantAnalysis $plantAnalysis): RedirectResponse
    {
        $validated = $request->validate([
            'note_type' => ['required', 'in:review,sourcing,warning,approval'],
            'body' => ['required', 'string', 'min:4', 'max:1000'],
        ]);

        AnalysisNote::create([
            'plant_analysis_id' => $plantAnalysis->id,
            'user_id' => Auth::id(),
            'author_name' => Auth::user()?->name ?? $plantAnalysis->researcher_name,
            'note_type' => $validated['note_type'],
            'body' => $validated['body'],
        ]);

        return back()->with('success', 'Catatan tim berhasil ditambahkan.');
    }

    public function storeBatch(Request $request, PlantAnalysis $plantAnalysis): RedirectResponse
    {
        $validated = $request->validate([
            'supplier_name' => ['required', 'string', 'max:120'],
            'target_qty' => ['required', 'integer', 'min:1', 'max:10000'],
            'agreed_unit_cost_idr' => ['required', 'integer', 'min:1000'],
            'status' => ['required', 'in:planned,quarantine,ready_export,shipped'],
            'target_ship_date' => ['nullable', 'date'],
        ]);

        SourcingBatch::create([
            'plant_analysis_id' => $plantAnalysis->id,
            'user_id' => Auth::id(),
            'batch_code' => 'FM-' . strtoupper(Str::random(6)),
            'supplier_name' => $validated['supplier_name'],
            'target_qty' => $validated['target_qty'],
            'agreed_unit_cost_idr' => $validated['agreed_unit_cost_idr'],
            'status' => $validated['status'],
            'target_ship_date' => $validated['target_ship_date'] ?? null,
        ]);

        return back()->with('success', 'Batch pengadaan supplier berhasil dicatat.');
    }

    public function compare(Request $request): View
    {
        $allPlants = PlantAnalysis::query()->orderByDesc('viability_score')->get(['id', 'common_name', 'category', 'viability_score']);

        $ids = collect($request->input('ids', []))
            ->map(fn ($id) => (int) $id)
            ->filter()
            ->unique()
            ->take(4)
            ->values();

        if ($ids->isEmpty()) {
            $selected = PlantAnalysis::query()->orderByDesc('viability_score')->take(3)->get();
        } else {
            $selected = PlantAnalysis::query()->whereIn('id', $ids)->orderByDesc('viability_score')->get();
        }

        return view('analyses.compare', [
            'allPlants' => $allPlants,
            'selected' => $selected,
        ]);
    }

    public function matrix(): View
    {
        $analyses = PlantAnalysis::query()->orderByDesc('viability_score')->get();

        return view('analyses.matrix', [
            'analyses' => $analyses,
            'categories' => self::CATEGORIES,
        ]);
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $analyses = $this->applyFilters(PlantAnalysis::query(), $request)
            ->orderByDesc('viability_score')
            ->get();

        $filename = 'florametrics-analisis-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($analyses) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM for clean Excel opening
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'ID',
                'Nama Tanaman',
                'Nama Ilmiah',
                'Kategori',
                'Asal Daerah',
                'Penginput',
                'Tanggal Riset',
                'Marketplace Utama',
                'Harga Lokal Min (IDR)',
                'Harga Lokal Max (IDR)',
                'Harga Global Min (USD)',
                'Harga Global Max (USD)',
                'Kurs (IDR)',
                'Estimasi Margin (%)',
                'Estimasi Net Profit (IDR)',
                'Google Trends (0-100)',
                'Arah Tren',
                'Kompetisi Keyword',
                'Stok Lokal',
                'Ketahanan Kirim',
                'Viability Score (0-100)',
                'Rekomendasi',
                'Status Workflow',
            ]);

            foreach ($analyses as $item) {
                fputcsv($handle, [
                    $item->id,
                    $item->common_name,
                    $item->scientific_name,
                    $item->category,
                    $item->origin_region,
                    $item->researcher_name,
                    $item->research_date?->format('Y-m-d'),
                    $item->primary_marketplace,
                    $item->local_price_min_idr,
                    $item->local_price_max_idr,
                    $item->global_price_min_usd,
                    $item->global_price_max_usd,
                    $item->exchange_rate_idr,
                    $item->estimated_margin_pct,
                    $item->estimated_net_profit_idr,
                    $item->google_trends_score,
                    $item->trend_direction_label,
                    $item->competition_label,
                    $item->stock_status_label,
                    $item->shipping_label,
                    $item->viability_score,
                    $item->recommendation_meta['label'],
                    $item->workflow_label,
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function applyFilters($query, Request $request)
    {
        if ($search = trim($request->string('q')->toString())) {
            $query->where(function ($sub) use ($search) {
                $sub->where('common_name', 'like', "%{$search}%")
                    ->orWhere('scientific_name', 'like', "%{$search}%")
                    ->orWhere('researcher_name', 'like', "%{$search}%")
                    ->orWhere('origin_region', 'like', "%{$search}%");
            });
        }

        if ($category = $request->string('category')->toString()) {
            $query->where('category', $category);
        }

        if ($rec = $request->string('recommendation')->toString()) {
            $query->where('recommendation', $rec);
        }

        if ($stock = $request->string('stock')->toString()) {
            $query->where('local_stock_status', $stock);
        }

        if ($status = $request->string('status')->toString()) {
            $query->where('workflow_status', $status);
        }

        if ($request->boolean('watchlisted')) {
            $query->where('is_watchlisted', true);
        }

        return $query;
    }

    private function validatePayload(Request $request): array
    {
        return $request->validate([
            'researcher_name' => ['required', 'string', 'max:120'],
            'common_name' => ['required', 'string', 'max:160'],
            'scientific_name' => ['nullable', 'string', 'max:180'],
            'category' => ['required', 'string', 'max:80'],
            'origin_region' => ['nullable', 'string', 'max:120'],
            'research_date' => ['required', 'date'],
            'care_difficulty' => ['required', 'in:mudah,sedang,sulit'],
            'shipping_resilience' => ['required', 'in:high,medium,low'],
            'exchange_rate_idr' => ['required', 'integer', 'min:5000', 'max:50000'],
            'local_price_min_idr' => ['required', 'integer', 'min:0'],
            'local_price_max_idr' => ['required', 'integer', 'gte:local_price_min_idr'],
            'global_price_min_usd' => ['required', 'numeric', 'min:0.5'],
            'global_price_max_usd' => ['required', 'numeric', 'gte:global_price_min_usd'],
            'estimated_logistics_idr' => ['required', 'integer', 'min:0'],
            'primary_marketplace' => ['required', 'string', 'max:80'],
            'global_listing_url' => ['nullable', 'url', 'max:500'],
            'local_supplier_url' => ['nullable', 'url', 'max:500'],
            'google_trends_score' => ['required', 'integer', 'min:0', 'max:100'],
            'trend_direction' => ['required', 'in:surging,growing,stable,seasonal,declining'],
            'monthly_search_volume' => ['required', 'integer', 'min:0'],
            'keyword_competition' => ['required', 'in:low,medium,high'],
            'local_stock_status' => ['required', 'in:abundant,moderate,scarce,endemic_rare'],
            'workflow_status' => ['required', 'in:draft,reviewed,approved,archived'],
            'competitive_advantage' => ['nullable', 'string', 'max:2000'],
            'risk_notes' => ['nullable', 'string', 'max:2000'],
            'summary_analysis' => ['required', 'string', 'min:10', 'max:5000'],
            'specimen_photo' => ['nullable', 'image', 'max:4096'],
            'trend_chart_photo' => ['nullable', 'image', 'max:4096'],
            'marketplace_proof_photo' => ['nullable', 'image', 'max:4096'],
        ]);
    }

    private function handleMediaUploads(Request $request, ?PlantAnalysis $existing = null): array
    {
        $map = [
            'specimen_photo' => 'specimen_photo_path',
            'trend_chart_photo' => 'trend_chart_photo_path',
            'marketplace_proof_photo' => 'marketplace_proof_photo_path',
        ];

        $paths = [];
        foreach ($map as $input => $column) {
            if ($request->hasFile($input)) {
                if ($existing && $existing->{$column}) {
                    Storage::disk('public')->delete($existing->{$column});
                }
                $paths[$column] = $request->file($input)->store('florametrics/evidence', 'public');
            }
        }

        return $paths;
    }

    private function resolveCategoryId(string $categoryName): int
    {
        $category = BotanicalCategory::firstOrCreate(
            ['name' => $categoryName],
            [
                'slug' => Str::slug($categoryName),
                'typical_care' => 'sedang',
                'shipping_note' => 'Gunakan sphagnum moss lembap terkontrol.',
            ]
        );

        return $category->id;
    }
}
