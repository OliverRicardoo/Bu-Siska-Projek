@extends('layouts.app')

@section('title', $analysis->common_name . ' — Dossier FloraMetrics')

@section('content')
    {{-- Top Breadcrumb & Actions --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
        <div class="flex items-center gap-2 text-xs text-[#6B7A71]">
            <a href="{{ route('analyses.index') }}" class="font-semibold text-[#2D6A4F] hover:underline">&larr; Katalog Riset</a>
            <span>/</span>
            <span>{{ $analysis->category }}</span>
            <span>/</span>
            <span class="text-[#1B4332] font-medium truncate">{{ $analysis->common_name }}</span>
        </div>

        <div class="flex flex-wrap items-center gap-2 no-print">
            <button type="button" onclick="window.print()"
                    class="inline-flex items-center gap-1.5 rounded-xl border border-[#D8D2C5] bg-white px-3.5 py-2 text-xs font-semibold text-[#1B4332] hover:border-[#2D6A4F] transition">
                Cetak / PDF
            </button>
            <form method="POST" action="{{ route('analyses.watchlist', $analysis) }}">
                @csrf
                @method('PATCH')
                <button type="submit"
                        class="inline-flex items-center gap-1.5 rounded-xl border px-3.5 py-2 text-xs font-semibold transition {{ $analysis->is_watchlisted ? 'border-amber-300 bg-amber-100 text-amber-950' : 'border-[#D8D2C5] bg-white text-[#44544A] hover:border-[#2D6A4F]' }}">
                    <span>{{ $analysis->is_watchlisted ? '★ Di Watchlist' : '☆ Tambah Watchlist' }}</span>
                </button>
            </form>

            <a href="{{ route('analyses.compare', ['ids' => [$analysis->id]]) }}"
               class="rounded-xl border border-[#D8D2C5] bg-white px-3.5 py-2 text-xs font-semibold text-[#1B4332] hover:border-[#2D6A4F] transition">
                Bandingkan
            </a>

            <a href="{{ route('analyses.edit', $analysis) }}"
               class="rounded-xl bg-[#1B4332] px-4 py-2 text-xs font-semibold text-white hover:bg-[#2D6A4F] transition">
                Edit Data
            </a>

            <form method="POST" action="{{ route('analyses.destroy', $analysis) }}" onsubmit="return confirm('Yakin ingin menghapus data analisis tanaman ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="rounded-xl border border-rose-200 bg-rose-50 px-3.5 py-2 text-xs font-semibold text-rose-700 hover:bg-rose-100 transition">
                    Hapus
                </button>
            </form>
        </div>
    </div>

    {{-- Hero Specimen Dossier --}}
    <div class="botanical-card overflow-hidden mb-6">
        <div class="grid grid-cols-1 lg:grid-cols-12">
            <div class="lg:col-span-4 h-64 lg:h-auto relative">
                @include('partials.specimen-visual', ['plant' => $analysis])
                <div class="absolute bottom-3 left-3 rounded-xl bg-black/55 backdrop-blur px-3 py-1.5 text-[11px] font-medium text-white">
                    Diriset {{ $analysis->research_date?->format('d M Y') }} oleh {{ $analysis->researcher_name }}
                </div>
            </div>

            <div class="lg:col-span-8 p-6 sm:p-8 flex flex-col justify-between">
                <div>
                    <div class="flex flex-wrap items-center gap-2 text-xs">
                        <span class="rounded-full bg-[#EFECE3] px-3 py-1 font-semibold text-[#1B4332]">{{ $analysis->category }}</span>
                        <span class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1 font-semibold {{ $analysis->recommendation_meta['badge_class'] }}">
                            <span class="h-1.5 w-1.5 rounded-full {{ $analysis->recommendation_meta['dot_class'] }}"></span>
                            {{ $analysis->recommendation_meta['label'] }}
                        </span>
                        <span class="rounded-full border border-[#D8D2C5] bg-white px-3 py-1 font-medium text-[#44544A]">
                            {{ $analysis->workflow_label }}
                        </span>
                    </div>

                    <h1 class="mt-3 font-editorial text-3xl sm:text-4xl font-bold text-[#1B4332]">{{ $analysis->common_name }}</h1>
                    @if ($analysis->scientific_name)
                        <div class="mt-1 font-editorial text-base italic text-[#6B7A71]">{{ $analysis->scientific_name }}</div>
                    @endif

                    <div class="mt-4 flex flex-wrap gap-x-6 gap-y-2 text-xs text-[#5C6B61]">
                        <span>Asal: <strong class="text-[#1A241E]">{{ $analysis->origin_region ?: 'Tidak spesifik' }}</strong></span>
                        <span>Perawatan: <strong class="text-[#1A241E] capitalize">{{ $analysis->care_difficulty }}</strong></span>
                        <span>Ketahanan Kirim: <strong class="text-[#1A241E]">{{ $analysis->shipping_label }}</strong></span>
                        <span>Stok Lokal: <strong class="text-[#1A241E]">{{ $analysis->stock_status_label }}</strong></span>
                    </div>
                </div>

                <div class="mt-6 pt-5 border-t border-[#EFECE3] grid grid-cols-2 sm:grid-cols-4 gap-4">
                    <div>
                        <div class="text-[11px] uppercase tracking-wider text-[#6B7A71]">Viability Score</div>
                        <div class="mt-1 font-mono text-3xl font-bold text-[#1B4332]">{{ $analysis->viability_score }}<span class="text-sm font-normal text-[#6B7A71]">/100</span></div>
                    </div>
                    <div>
                        <div class="text-[11px] uppercase tracking-wider text-[#6B7A71]">Gross Margin</div>
                        <div class="mt-1 font-mono text-3xl font-bold text-emerald-800">{{ number_format((float) $analysis->estimated_margin_pct, 1) }}%</div>
                    </div>
                    <div>
                        <div class="text-[11px] uppercase tracking-wider text-[#6B7A71]">Net Profit / Unit</div>
                        <div class="mt-1 font-mono text-xl font-bold text-[#C4623D]">Rp {{ number_format($analysis->estimated_net_profit_idr, 0, ',', '.') }}</div>
                    </div>
                    <div>
                        <div class="text-[11px] uppercase tracking-wider text-[#6B7A71]">Google Trends</div>
                        <div class="mt-1 font-mono text-xl font-bold text-[#1B4332]">{{ $analysis->google_trends_score }}/100</div>
                        <div class="text-[11px] text-[#6B7A71]">{{ $analysis->trend_direction_label }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Middle Analytics Grid: Radar + Financial Waterfall + Checklist --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-6">
        {{-- 5-Axis Radar --}}
        <div class="lg:col-span-5 botanical-card p-6">
            <h2 class="font-editorial text-lg font-bold text-[#1B4332]">Radar Kelayakan 5 Dimensi</h2>
            <p class="text-xs text-[#6B7A71] mb-4">Keseimbangan profitabilitas, minat pasar, kelangkaan, celah SEO, dan keamanan transit.</p>
            <div class="h-72 relative">
                <canvas id="specimenRadar"></canvas>
            </div>
        </div>

        {{-- Arbitrage Breakdown & Marketplace Links --}}
        <div class="lg:col-span-4 botanical-card p-6 flex flex-col justify-between">
            <div>
                <h2 class="font-editorial text-lg font-bold text-[#1B4332]">Rincian Arbitrase Harga</h2>
                <p class="text-xs text-[#6B7A71] mb-4">Basis kurs Rp {{ number_format($analysis->exchange_rate_idr, 0, ',', '.') }} / USD via {{ $analysis->primary_marketplace }}.</p>

                <div class="space-y-3 text-xs">
                    <div class="flex justify-between py-2 border-b border-[#EFECE3]">
                        <span class="text-[#5C6B61]">Rentang Modal Lokal</span>
                        <span class="font-mono font-semibold text-[#1A241E]">
                            Rp {{ number_format($analysis->local_price_min_idr, 0, ',', '.') }} – {{ number_format($analysis->local_price_max_idr, 0, ',', '.') }}
                        </span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-[#EFECE3]">
                        <span class="text-[#5C6B61]">Biaya Karantina &amp; Packing</span>
                        <span class="font-mono font-semibold text-[#1A241E]">
                            Rp {{ number_format($analysis->estimated_logistics_idr, 0, ',', '.') }}
                        </span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-[#EFECE3]">
                        <span class="text-[#5C6B61]">Rentang Harga Global</span>
                        <span class="font-mono font-semibold text-[#1A241E]">
                            ${{ number_format((float) $analysis->global_price_min_usd, 2) }} – ${{ number_format((float) $analysis->global_price_max_usd, 2) }}
                        </span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-[#EFECE3]">
                        <span class="text-[#5C6B61]">Rata-rata Pendapatan IDR</span>
                        <span class="font-mono font-semibold text-[#1B4332]">
                            Rp {{ number_format($analysis->average_global_price_idr, 0, ',', '.') }}
                        </span>
                    </div>
                    <div class="flex justify-between py-2">
                        <span class="font-semibold text-[#1B4332]">Pencarian / Kompetisi</span>
                        <span class="font-mono font-semibold text-[#1B4332]">{{ number_format($analysis->monthly_search_volume, 0, ',', '.') }}/bln · {{ $analysis->competition_label }}</span>
                    </div>
                </div>
            </div>

            <div class="mt-5 flex flex-wrap gap-2">
                @if ($analysis->global_listing_url)
                    <a href="{{ $analysis->global_listing_url }}" target="_blank" rel="noopener noreferrer"
                       class="flex-1 text-center rounded-xl bg-[#EFECE3] px-3 py-2 text-xs font-semibold text-[#1B4332] hover:bg-[#E2DDD0] transition">
                        Buka Referensi {{ $analysis->primary_marketplace }} &nearr;
                    </a>
                @endif
                @if ($analysis->local_supplier_url)
                    <a href="{{ $analysis->local_supplier_url }}" target="_blank" rel="noopener noreferrer"
                       class="flex-1 text-center rounded-xl border border-[#D8D2C5] px-3 py-2 text-xs font-semibold text-[#44544A] hover:border-[#2D6A4F] transition">
                        Supplier Lokal &nearr;
                    </a>
                @endif
            </div>
        </div>

        {{-- Interactive Export Checklist & Status --}}
        <div class="lg:col-span-3 botanical-card p-6">
            <h2 class="font-editorial text-lg font-bold text-[#1B4332]">Kesiapan Ekspor</h2>
            <p class="text-xs text-[#6B7A71] mb-4">Validasi SOP karantina dan status persetujuan.</p>

            <form method="POST" action="{{ route('analyses.checklist', $analysis) }}" class="space-y-4">
                @csrf
                @method('PATCH')

                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wider text-[#6B7A71] mb-1">Status Workflow</label>
                    <select name="workflow_status" class="botanical-input text-xs">
                        <option value="draft" @selected($analysis->workflow_status === 'draft')>Draft Riset</option>
                        <option value="reviewed" @selected($analysis->workflow_status === 'reviewed')>Sudah Direview</option>
                        <option value="approved" @selected($analysis->workflow_status === 'approved')>Disetujui Sourcing</option>
                        <option value="archived" @selected($analysis->workflow_status === 'archived')>Diarsipkan</option>
                    </select>
                </div>

                @php
                    $checklist = $analysis->export_checklist ?? [];
                    $items = [
                        'phytosanitary_ready' => 'Dokumen Phytosanitary Siap',
                        'tissue_culture_verified' => 'Asal Kultur / Nursery Terverifikasi',
                        'root_medium_sterile' => 'Media Akar Bebas Tanah (Moss)',
                        'packaging_tested' => 'Uji Ketahanan Box Transit Lolos',
                    ];
                @endphp

                <div class="space-y-2.5">
                    @foreach ($items as $key => $label)
                        <label class="flex items-start gap-2.5 text-xs text-[#1A241E] cursor-pointer">
                            <input type="checkbox" name="checklist[{{ $key }}]" value="1" @checked(!empty($checklist[$key]))
                                   class="mt-0.5 rounded border-[#D8D2C5] text-[#1B4332] focus:ring-[#2D6A4F]">
                            <span>{{ $label }}</span>
                        </label>
                    @endforeach
                </div>

                <button type="submit" class="w-full rounded-xl bg-[#1B4332] px-4 py-2 text-xs font-semibold text-white hover:bg-[#2D6A4F] transition">
                    Simpan Status &amp; Checklist
                </button>
            </form>
        </div>
    </div>

    {{-- Research Insights, Evidence Gallery & Team Notes --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7 space-y-6">
            <div class="botanical-card p-6 space-y-5">
                <h2 class="font-editorial text-xl font-bold text-[#1B4332]">Narasi &amp; Sintesis Analis</h2>

                @if ($analysis->competitive_advantage)
                    <div class="rounded-2xl border border-emerald-200 bg-emerald-50/60 p-4">
                        <div class="text-xs font-semibold uppercase tracking-wider text-emerald-900">Keunggulan Kompetitif</div>
                        <p class="mt-1 text-sm text-emerald-950 leading-relaxed">{{ $analysis->competitive_advantage }}</p>
                    </div>
                @endif

                @if ($analysis->risk_notes)
                    <div class="rounded-2xl border border-amber-200 bg-amber-50/70 p-4">
                        <div class="text-xs font-semibold uppercase tracking-wider text-amber-900">Risiko &amp; Mitigasi Karantina</div>
                        <p class="mt-1 text-sm text-amber-950 leading-relaxed">{{ $analysis->risk_notes }}</p>
                    </div>
                @endif

                <div>
                    <div class="text-xs font-semibold uppercase tracking-wider text-[#6B7A71]">Kesimpulan Keputusan</div>
                    <p class="mt-1.5 text-sm text-[#1A241E] leading-relaxed whitespace-pre-line">{{ $analysis->summary_analysis }}</p>
                </div>
            </div>

            @if ($analysis->specimen_photo_path || $analysis->marketplace_proof_photo_path || $analysis->trend_chart_photo_path)
                <div class="botanical-card p-6">
                    <h2 class="font-editorial text-lg font-bold text-[#1B4332] mb-4">Galeri Bukti Riset</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        @foreach ([
                            ['path' => $analysis->specimen_photo_path, 'label' => 'Foto Spesimen'],
                            ['path' => $analysis->marketplace_proof_photo_path, 'label' => 'Bukti e-Rank / Marketplace'],
                            ['path' => $analysis->trend_chart_photo_path, 'label' => 'Bukti Google Trends'],
                        ] as $media)
                            @if ($media['path'])
                                <button type="button"
                                        onclick="openLightbox('{{ asset('storage/' . $media['path']) }}', '{{ $media['label'] }}')"
                                        class="group text-left block rounded-xl overflow-hidden border border-[#E6E1D6]">
                                    <img src="{{ asset('storage/' . $media['path']) }}" alt="{{ $media['label'] }}" class="h-36 w-full object-cover group-hover:scale-105 transition duration-300">
                                    <div class="bg-[#FCFBF8] px-3 py-2 text-[11px] font-semibold text-[#1B4332]">{{ $media['label'] }} · Perbesar</div>
                                </button>
                            @endif
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Rencana Batch Pengadaan Supplier --}}
            <div class="botanical-card p-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h2 class="font-editorial text-lg font-bold text-[#1B4332]">Batch Pengadaan Supplier</h2>
                        <p class="text-xs text-[#6B7A71]">Pencatatan kuota pembelian nursery &amp; jadwal karantina ekspor.</p>
                    </div>
                </div>

                @if ($analysis->sourcingBatches->isNotEmpty())
                    <div class="overflow-x-auto mb-5">
                        <table class="min-w-full divide-y divide-[#EFECE3] text-xs">
                            <thead class="bg-[#EFECE3]/70 text-left text-[11px] font-semibold uppercase text-[#44544A]">
                                <tr>
                                    <th class="px-3 py-2">Kode Batch</th>
                                    <th class="px-3 py-2">Supplier</th>
                                    <th class="px-3 py-2">Qty</th>
                                    <th class="px-3 py-2">Harga Deal</th>
                                    <th class="px-3 py-2">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#EFECE3]">
                                @foreach ($analysis->sourcingBatches as $batch)
                                    <tr>
                                        <td class="px-3 py-2.5 font-mono font-semibold text-[#1B4332]">{{ $batch->batch_code }}</td>
                                        <td class="px-3 py-2.5">{{ $batch->supplier_name }}</td>
                                        <td class="px-3 py-2.5 font-mono">{{ $batch->target_qty }} unit</td>
                                        <td class="px-3 py-2.5 font-mono">Rp {{ number_format($batch->agreed_unit_cost_idr, 0, ',', '.') }}</td>
                                        <td class="px-3 py-2.5"><span class="rounded-full bg-[#EFECE3] px-2 py-0.5 text-[11px] font-medium">{{ $batch->status_label }}</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

                <form method="POST" action="{{ route('analyses.batches.store', $analysis) }}" class="no-print grid grid-cols-1 sm:grid-cols-5 gap-2.5 pt-3 border-t border-[#EFECE3]">
                    @csrf
                    <input type="text" name="supplier_name" required placeholder="Nama Nursery / Supplier" class="sm:col-span-2 botanical-input text-xs">
                    <input type="number" name="target_qty" min="1" value="15" required placeholder="Qty" class="botanical-input text-xs font-mono">
                    <input type="number" name="agreed_unit_cost_idr" min="1000" step="1000" value="{{ $analysis->local_price_min_idr }}" required placeholder="Harga Deal IDR" class="botanical-input text-xs font-mono">
                    <input type="hidden" name="status" value="planned">
                    <button type="submit" class="rounded-xl bg-[#1B4332] px-3 py-2 text-xs font-semibold text-white hover:bg-[#2D6A4F] transition">
                        + Catat Batch
                    </button>
                </form>
            </div>
        </div>

        {{-- Team Collaboration Notes --}}
        <div class="lg:col-span-5 botanical-card p-6 no-print">
            <h2 class="font-editorial text-xl font-bold text-[#1B4332]">Diskusi &amp; Catatan Tim</h2>
            <p class="text-xs text-[#6B7A71] mb-4">Koordinasi antar peneliti, analis pasar, dan tim sourcing nursery.</p>

            <form method="POST" action="{{ route('analyses.notes.store', $analysis) }}" class="space-y-3 pb-5 border-b border-[#EFECE3]">
                @csrf
                <select name="note_type" class="botanical-input text-xs">
                    <option value="review">Review Analis</option>
                    <option value="sourcing">Catatan Supplier / Nursery</option>
                    <option value="warning">Peringatan Risiko</option>
                    <option value="approval">Keputusan Tim</option>
                </select>
                <textarea name="body" rows="3" required class="botanical-input text-xs" placeholder="Tulis hasil verifikasi supplier, estimasi stok, atau masukan harga..."></textarea>
                <button type="submit" class="rounded-xl bg-[#C4623D] px-4 py-2 text-xs font-semibold text-white hover:bg-[#AD512E] transition">
                    Kirim Catatan
                </button>
            </form>

            <div class="mt-4 space-y-3 max-h-96 overflow-y-auto pr-1">
                @forelse ($analysis->notes as $note)
                    <div class="rounded-2xl border border-[#EFECE3] bg-[#FCFBF8] p-3.5">
                        <div class="flex items-center justify-between text-[11px]">
                            <span class="font-semibold text-[#1B4332]">{{ $note->author_name }}</span>
                            <span class="rounded-md bg-[#EFECE3] px-2 py-0.5 font-medium text-[#44544A]">{{ $note->note_type_label }}</span>
                        </div>
                        <p class="mt-1.5 text-xs text-[#1A241E] leading-relaxed">{{ $note->body }}</p>
                        <div class="mt-1.5 text-[10px] text-[#6B7A71]">{{ $note->created_at?->diffForHumans() }}</div>
                    </div>
                @empty
                    <div class="py-6 text-center text-xs text-[#6B7A71]">Belum ada catatan tim untuk spesimen ini.</div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Evidence Lightbox Modal --}}
    <div id="evidenceLightbox" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/80 p-4 backdrop-blur-xs" onclick="closeLightbox()">
        <div class="relative max-w-4xl w-full rounded-2xl bg-[#1A241E] p-3 shadow-2xl" onclick="event.stopPropagation()">
            <div class="flex items-center justify-between px-2 pb-2 text-xs text-white">
                <span id="lightboxCaption" class="font-semibold"></span>
                <button type="button" onclick="closeLightbox()" class="rounded-lg bg-white/15 px-2.5 py-1 hover:bg-white/25">Tutup &times;</button>
            </div>
            <img id="lightboxImage" src="" alt="" class="max-h-[78vh] w-full rounded-xl object-contain bg-black/40">
        </div>
    </div>
@endsection

@push('scripts')
<script>
function openLightbox(src, title) {
    const modal = document.getElementById('evidenceLightbox');
    document.getElementById('lightboxImage').src = src;
    document.getElementById('lightboxCaption').textContent = title;
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}
function closeLightbox() {
    const modal = document.getElementById('evidenceLightbox');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}
document.addEventListener('DOMContentLoaded', () => {
    const dims = @json($radarDimensions);
    const ctx = document.getElementById('specimenRadar');
    if (ctx && window.Chart) {
        new Chart(ctx, {
            type: 'radar',
            data: {
                labels: Object.keys(dims),
                datasets: [{
                    label: @json($analysis->common_name),
                    data: Object.values(dims),
                    fill: true,
                    backgroundColor: 'rgba(45, 106, 79, 0.20)',
                    borderColor: '#1B4332',
                    pointBackgroundColor: '#C4623D',
                    pointBorderColor: '#FFFFFF',
                    pointRadius: 4,
                    borderWidth: 2,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    r: {
                        min: 0,
                        max: 100,
                        ticks: { stepSize: 25, backdropColor: 'transparent', font: { size: 10 } },
                        grid: { color: '#E6E1D6' },
                        angleLines: { color: '#E6E1D6' },
                        pointLabels: { color: '#1B4332', font: { size: 11, weight: '600' } }
                    }
                }
            }
        });
    }
});
</script>
@endpush
