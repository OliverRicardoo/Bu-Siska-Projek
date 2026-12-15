@extends('layouts.app')

@section('title', 'Ringkasan Intelijen — FloraMetrics')

@section('content')
    {{-- Hero Editorial Header --}}
    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4 mb-8">
        <div>
            <div class="inline-flex items-center gap-2 rounded-full border border-[#D8D2C5] bg-white px-3 py-1 text-xs font-medium text-[#2D6A4F]">
                <span class="h-2 w-2 rounded-full bg-[#2D6A4F]"></span>
                Workspace Riset Ekspor &amp; Pasar Tanaman
            </div>
            <h1 class="mt-3 font-editorial text-3xl sm:text-4xl font-bold tracking-tight text-[#1B4332]">
                Ringkasan Intelijen Botani
            </h1>
            <p class="mt-1.5 text-sm text-[#5C6B61] max-w-2xl">
                Pantau skor kelayakan spesimen, peluang margin arbitrase IDR–USD, dan prioritas sourcing tim riset secara langsung.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('analyses.export') }}"
               class="inline-flex items-center gap-2 rounded-xl border border-[#D8D2C5] bg-white px-4 py-2 text-xs font-semibold text-[#1B4332] hover:border-[#2D6A4F] transition">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                    <polyline points="7 10 12 15 17 10"/>
                    <line x1="12" y1="15" x2="12" y2="3"/>
                </svg>
                Unduh CSV
            </a>
            <a href="{{ route('analyses.matrix') }}"
               class="inline-flex items-center gap-2 rounded-xl border border-[#D8D2C5] bg-white px-4 py-2 text-xs font-semibold text-[#1B4332] hover:border-[#2D6A4F] transition">
                Lihat Matriks 4-Kuadran
            </a>
            <a href="{{ route('analyses.create') }}"
               class="inline-flex items-center gap-2 rounded-xl bg-[#1B4332] px-4 py-2 text-xs font-semibold text-white hover:bg-[#2D6A4F] transition">
                + Input Spesimen Baru
            </a>
        </div>
    </div>

    {{-- KPI Metric Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="botanical-card p-5">
            <div class="flex items-center justify-between text-xs font-semibold uppercase tracking-wider text-[#6B7A71]">
                <span>Total Spesimen</span>
                <span class="rounded-lg bg-[#EFECE3] px-2 py-0.5 text-[11px] text-[#1B4332]">Aktif</span>
            </div>
            <div class="mt-3 font-mono text-3xl font-semibold text-[#1B4332] tabular-nums">{{ $stats['total'] }}</div>
            <div class="mt-1 text-xs text-[#6B7A71]">{{ $stats['rare_count'] }} berstatus langka/endemik</div>
        </div>

        <div class="botanical-card p-5">
            <div class="flex items-center justify-between text-xs font-semibold uppercase tracking-wider text-[#6B7A71]">
                <span>Prioritas Ekspor</span>
                <span class="rounded-lg bg-emerald-100 px-2 py-0.5 text-[11px] text-emerald-800">Strong Buy</span>
            </div>
            <div class="mt-3 font-mono text-3xl font-semibold text-emerald-800 tabular-nums">{{ $stats['strong_buy'] }}</div>
            <div class="mt-1 text-xs text-[#6B7A71]">{{ $stats['watchlisted'] }} masuk watchlist tim</div>
        </div>

        <div class="botanical-card p-5">
            <div class="flex items-center justify-between text-xs font-semibold uppercase tracking-wider text-[#6B7A71]">
                <span>Rata-Rata Skor</span>
                <span class="rounded-lg bg-[#EFECE3] px-2 py-0.5 text-[11px] text-[#1B4332]">0–100</span>
            </div>
            <div class="mt-3 font-mono text-3xl font-semibold text-[#1B4332] tabular-nums">{{ $stats['avg_viability'] }}</div>
            <div class="mt-1 text-xs text-[#6B7A71]">Indeks kelayakan komersial</div>
        </div>

        <div class="botanical-card p-5">
            <div class="flex items-center justify-between text-xs font-semibold uppercase tracking-wider text-[#6B7A71]">
                <span>Rata-Rata Margin</span>
                <span class="rounded-lg bg-amber-100 px-2 py-0.5 text-[11px] text-amber-900">Net Est.</span>
            </div>
            <div class="mt-3 font-mono text-3xl font-semibold text-[#C4623D] tabular-nums">{{ $stats['avg_margin'] }}%</div>
            <div class="mt-1 text-xs text-[#6B7A71]">Setelah estimasi karantina &amp; kirim</div>
        </div>
    </div>

    {{-- Analytics Charts Row --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-8">
        <div class="lg:col-span-7 botanical-card p-6">
            <div class="flex items-center justify-between gap-2 mb-4">
                <div>
                    <h2 class="font-editorial text-lg font-bold text-[#1B4332]">Peta Peluang: Viability Score vs Margin (%)</h2>
                    <p class="text-xs text-[#6B7A71]">Klik titik spesimen pada grafik untuk membuka dossier lengkap.</p>
                </div>
                <span class="rounded-full bg-[#EFECE3] px-3 py-1 text-[11px] font-medium text-[#44544A]">Interaktif</span>
            </div>
            <div class="h-72 relative">
                <canvas id="opportunityChart"></canvas>
            </div>
        </div>

        <div class="lg:col-span-5 botanical-card p-6">
            <div class="mb-4">
                <h2 class="font-editorial text-lg font-bold text-[#1B4332]">Performa per Kategori Botani</h2>
                <p class="text-xs text-[#6B7A71]">Rata-rata Viability Score berdasarkan famili tanaman.</p>
            </div>
            <div class="h-72 relative">
                <canvas id="categoryChart"></canvas>
            </div>
        </div>
    </div>

    {{-- Spotlight Top 3 Picks --}}
    <div class="mb-8">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="font-editorial text-2xl font-bold text-[#1B4332]">Top 3 Spesimen Rekomendasi Minggu Ini</h2>
                <p class="text-xs text-[#6B7A71]">Diurutkan otomatis berdasarkan skor kelayakan tertinggi.</p>
            </div>
            <a href="{{ route('analyses.index') }}" class="text-xs font-semibold text-[#C4623D] hover:underline">Lihat semua katalog &rarr;</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            @forelse ($topPicks as $index => $plant)
                <div class="botanical-card botanical-card-hover overflow-hidden flex flex-col">
                    <div class="relative h-44 overflow-hidden">
                        @include('partials.specimen-visual', ['plant' => $plant])
                        <div class="absolute top-3 left-3 flex items-center gap-1.5">
                            <span class="rounded-full bg-[#1B4332]/90 backdrop-blur px-2.5 py-1 font-mono text-[11px] font-semibold text-white">
                                #{{ $index + 1 }} · Skor {{ $plant->viability_score }}
                            </span>
                        </div>
                        <form method="POST" action="{{ route('analyses.watchlist', $plant) }}" class="absolute top-3 right-3">
                            @csrf
                            @method('PATCH')
                            <button type="submit" title="Toggle Watchlist"
                                    class="flex h-8 w-8 items-center justify-center rounded-full backdrop-blur transition {{ $plant->is_watchlisted ? 'bg-amber-400 text-amber-950' : 'bg-black/40 text-white hover:bg-black/60' }}">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="{{ $plant->is_watchlisted ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2">
                                    <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                                </svg>
                            </button>
                        </form>
                    </div>

                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2 text-[11px]">
                                <span class="font-semibold uppercase tracking-wider text-[#6B7A71]">{{ $plant->category }}</span>
                                <span class="inline-flex items-center gap-1 rounded-full border px-2 py-0.5 font-semibold {{ $plant->recommendation_meta['badge_class'] }}">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $plant->recommendation_meta['dot_class'] }}"></span>
                                    {{ $plant->recommendation_meta['label'] }}
                                </span>
                            </div>
                            <h3 class="mt-2 font-editorial text-lg font-bold text-[#1B4332] leading-snug">
                                <a href="{{ route('analyses.show', $plant) }}" class="hover:text-[#C4623D] transition">{{ $plant->common_name }}</a>
                            </h3>
                            @if ($plant->scientific_name)
                                <div class="text-xs italic text-[#6B7A71]">{{ $plant->scientific_name }}</div>
                            @endif
                        </div>

                        <div class="mt-4 pt-4 border-t border-[#EFECE3] grid grid-cols-2 gap-3 text-xs">
                            <div>
                                <div class="text-[11px] text-[#6B7A71]">Est. Margin</div>
                                <div class="font-mono font-semibold text-emerald-800">{{ number_format((float) $plant->estimated_margin_pct, 1) }}%</div>
                            </div>
                            <div>
                                <div class="text-[11px] text-[#6B7A71]">Net Profit / Unit</div>
                                <div class="font-mono font-semibold text-[#1B4332]">Rp {{ number_format($plant->estimated_net_profit_idr, 0, ',', '.') }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-3 botanical-card p-8 text-center text-sm text-[#6B7A71]">
                    Belum ada data analisis. Mulai tambahkan riset tanaman pertama Anda!
                </div>
            @endforelse
        </div>
    </div>

    {{-- Bottom Split: Recent Submissions & Team Notes --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7 botanical-card p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-editorial text-lg font-bold text-[#1B4332]">Riset Terbaru Masuk</h2>
                <a href="{{ route('analyses.index', ['sort' => 'newest']) }}" class="text-xs font-semibold text-[#2D6A4F] hover:underline">Semua data</a>
            </div>
            <div class="divide-y divide-[#EFECE3]">
                @foreach ($recentAnalyses as $item)
                    <a href="{{ route('analyses.show', $item) }}" class="flex items-center justify-between gap-4 py-3 hover:bg-[#FCFBF8] -mx-2 px-2 rounded-xl transition">
                        <div class="min-w-0">
                            <div class="font-semibold text-sm text-[#1B4332] truncate">{{ $item->common_name }}</div>
                            <div class="text-xs text-[#6B7A71] mt-0.5">
                                {{ $item->researcher_name }} · {{ $item->research_date?->format('d M Y') }} · {{ $item->primary_marketplace }}
                            </div>
                        </div>
                        <div class="flex items-center gap-3 shrink-0">
                            <div class="text-right">
                                <div class="font-mono text-xs font-semibold text-[#1B4332]">{{ number_format((float) $item->estimated_margin_pct, 1) }}% margin</div>
                                <div class="text-[11px] text-[#6B7A71]">Skor {{ $item->viability_score }}</div>
                            </div>
                            <span class="h-2.5 w-2.5 rounded-full {{ $item->recommendation_meta['dot_class'] }}"></span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>

        <div class="lg:col-span-5 botanical-card p-6">
            <h2 class="font-editorial text-lg font-bold text-[#1B4332] mb-4">Catatan Review Tim</h2>
            <div class="space-y-3">
                @forelse ($recentNotes as $note)
                    <div class="rounded-xl border border-[#EFECE3] bg-[#FCFBF8] p-3.5">
                        <div class="flex items-center justify-between text-[11px]">
                            <span class="font-semibold text-[#1B4332]">{{ $note->author_name }}</span>
                            <span class="rounded-md bg-[#EFECE3] px-2 py-0.5 text-[#44544A]">{{ $note->note_type_label }}</span>
                        </div>
                        @if ($note->plantAnalysis)
                            <a href="{{ route('analyses.show', $note->plantAnalysis) }}" class="mt-1 block text-xs font-semibold text-[#C4623D] hover:underline">
                                {{ $note->plantAnalysis->common_name }}
                            </a>
                        @endif
                        <p class="mt-1 text-xs text-[#44544A] leading-relaxed">{{ $note->body }}</p>
                    </div>
                @empty
                    <div class="rounded-xl border border-dashed border-[#D8D2C5] p-6 text-center text-xs text-[#6B7A71]">
                        Belum ada catatan diskusi tim. Buka detail tanaman untuk menulis review sourcing.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const scatterData = @json($scatterPoints);
    const categoryData = @json($categoryChart);

    const colorFor = (rec) => {
        if (rec === 'strong_buy') return '#1B4332';
        if (rec === 'watchlist') return '#D97706';
        return '#C4623D';
    };

    const oppCtx = document.getElementById('opportunityChart');
    if (oppCtx && window.Chart) {
        new Chart(oppCtx, {
            type: 'bubble',
            data: {
                datasets: [{
                    label: 'Spesimen Tanaman',
                    data: scatterData.map(p => ({
                        x: p.score,
                        y: p.margin,
                        r: Math.max(7, Math.round(p.trends / 6)),
                        meta: p,
                    })),
                    backgroundColor: scatterData.map(p => colorFor(p.recommendation) + 'CC'),
                    borderColor: scatterData.map(p => colorFor(p.recommendation)),
                    borderWidth: 1.5,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                onClick: (_evt, elements) => {
                    if (elements.length > 0) {
                        const raw = elements[0].element.$context.raw;
                        if (raw?.meta?.url) window.location.href = raw.meta.url;
                    }
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: (ctx) => {
                                const m = ctx.raw.meta;
                                return `${m.name} — Skor: ${m.score}/100 · Margin: ${m.margin}% · Trends: ${m.trends}`;
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        title: { display: true, text: 'Viability Score (0–100)', color: '#44544A' },
                        min: 0,
                        max: 100,
                        grid: { color: '#EFECE3' },
                    },
                    y: {
                        title: { display: true, text: 'Estimasi Margin (%)', color: '#44544A' },
                        grid: { color: '#EFECE3' },
                    }
                }
            }
        });
    }

    const catCtx = document.getElementById('categoryChart');
    if (catCtx && window.Chart) {
        new Chart(catCtx, {
            type: 'bar',
            data: {
                labels: categoryData.map(c => c.category),
                datasets: [{
                    label: 'Rata-rata Viability Score',
                    data: categoryData.map(c => c.avg_score),
                    backgroundColor: '#2D6A4F',
                    borderRadius: 8,
                    barThickness: 18,
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { min: 0, max: 100, grid: { color: '#EFECE3' } },
                    y: { grid: { display: false } }
                }
            }
        });
    }
});
</script>
@endpush
