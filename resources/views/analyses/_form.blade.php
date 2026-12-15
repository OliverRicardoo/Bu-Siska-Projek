@php
    $isEdit = $analysis->exists;
@endphp

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    {{-- Left 8 Columns: Structured Botanical & Market Research Studio --}}
    <div class="lg:col-span-8 space-y-6">
        {{-- Section 1: Identitas Spesimen & Penginput --}}
        <section class="botanical-card p-6">
            <div class="flex items-center gap-3 pb-4 border-b border-[#EFECE3]">
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-[#1B4332] font-mono text-xs font-bold text-white">01</span>
                <div>
                    <h2 class="font-editorial text-lg font-bold text-[#1B4332]">Identitas Botani &amp; Peneliti</h2>
                    <p class="text-xs text-[#6B7A71]">Catat taksonomi tanaman, asal daerah, dan karakteristik budidaya.</p>
                </div>
            </div>

            <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-[#44544A] mb-1.5">Nama Penginput <span class="text-[#C4623D]">*</span></label>
                    <input type="text" name="researcher_name" value="{{ old('researcher_name', $analysis->researcher_name) }}" required class="botanical-input" placeholder="Nama peneliti">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#44544A] mb-1.5">Tanggal Riset <span class="text-[#C4623D]">*</span></label>
                    <input type="date" name="research_date" value="{{ old('research_date', optional($analysis->research_date)->format('Y-m-d') ?? now()->toDateString()) }}" required class="botanical-input">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#44544A] mb-1.5">Nama Populer / Kultivar <span class="text-[#C4623D]">*</span></label>
                    <input type="text" name="common_name" id="sim-name" value="{{ old('common_name', $analysis->common_name) }}" required class="botanical-input" placeholder="Misal: Anthurium Papillilaminum Hybrid">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#44544A] mb-1.5">Nama Ilmiah (Opsional)</label>
                    <input type="text" name="scientific_name" value="{{ old('scientific_name', $analysis->scientific_name) }}" class="botanical-input italic" placeholder="Misal: Anthurium papillilaminum">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#44544A] mb-1.5">Kategori / Famili <span class="text-[#C4623D]">*</span></label>
                    <select name="category" required class="botanical-input">
                        @foreach ($categories as $cat)
                            <option value="{{ $cat }}" @selected(old('category', $analysis->category) === $cat)>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#44544A] mb-1.5">Asal Daerah / Greenhouse</label>
                    <input type="text" name="origin_region" value="{{ old('origin_region', $analysis->origin_region) }}" class="botanical-input" placeholder="Misal: Bogor, Jawa Barat">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#44544A] mb-1.5">Tingkat Perawatan <span class="text-[#C4623D]">*</span></label>
                    <select name="care_difficulty" required class="botanical-input">
                        <option value="mudah" @selected(old('care_difficulty', $analysis->care_difficulty) === 'mudah')>Mudah (Beginner Friendly)</option>
                        <option value="sedang" @selected(old('care_difficulty', $analysis->care_difficulty) === 'sedang')>Sedang (Kolektor Menengah)</option>
                        <option value="sulit" @selected(old('care_difficulty', $analysis->care_difficulty) === 'sulit')>Sulit (Butuh Kelembapan Khusus)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#44544A] mb-1.5">Ketahanan Pengiriman Ekspor <span class="text-[#C4623D]">*</span></label>
                    <select name="shipping_resilience" id="sim-shipping" required class="botanical-input">
                        <option value="high" @selected(old('shipping_resilience', $analysis->shipping_resilience) === 'high')>Kuat (Tahan transit 14+ hari)</option>
                        <option value="medium" @selected(old('shipping_resilience', $analysis->shipping_resilience) === 'medium')>Sedang (Transit 7–14 hari)</option>
                        <option value="low" @selected(old('shipping_resilience', $analysis->shipping_resilience) === 'low')>Rentan (Wajib ekspres &lt;7 hari)</option>
                    </select>
                </div>
            </div>
        </section>

        {{-- Section 2: Kalkulasi Arbitrase & Harga Pasar --}}
        <section class="botanical-card p-6">
            <div class="flex items-center gap-3 pb-4 border-b border-[#EFECE3]">
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-[#1B4332] font-mono text-xs font-bold text-white">02</span>
                <div>
                    <h2 class="font-editorial text-lg font-bold text-[#1B4332]">Arbitrase Harga &amp; Struktur Biaya</h2>
                    <p class="text-xs text-[#6B7A71]">Masukkan rentang harga modal lokal (IDR) dan harga jual pasar global (USD).</p>
                </div>
            </div>

            <div class="mt-5 grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-[#44544A] mb-1.5">Harga Lokal Min (IDR) <span class="text-[#C4623D]">*</span></label>
                    <input type="number" min="0" step="1000" name="local_price_min_idr" id="sim-local-min" value="{{ old('local_price_min_idr', $analysis->local_price_min_idr ?? 150000) }}" required class="botanical-input font-mono">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#44544A] mb-1.5">Harga Lokal Max (IDR) <span class="text-[#C4623D]">*</span></label>
                    <input type="number" min="0" step="1000" name="local_price_max_idr" id="sim-local-max" value="{{ old('local_price_max_idr', $analysis->local_price_max_idr ?? 250000) }}" required class="botanical-input font-mono">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#44544A] mb-1.5">Est. Karantina &amp; Packing (IDR) <span class="text-[#C4623D]">*</span></label>
                    <input type="number" min="0" step="5000" name="estimated_logistics_idr" id="sim-logistics" value="{{ old('estimated_logistics_idr', $analysis->estimated_logistics_idr ?? 140000) }}" required class="botanical-input font-mono">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#44544A] mb-1.5">Harga Global Min (USD) <span class="text-[#C4623D]">*</span></label>
                    <input type="number" min="0.5" step="0.5" name="global_price_min_usd" id="sim-global-min" value="{{ old('global_price_min_usd', $analysis->global_price_min_usd ?? 45) }}" required class="botanical-input font-mono">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#44544A] mb-1.5">Harga Global Max (USD) <span class="text-[#C4623D]">*</span></label>
                    <input type="number" min="0.5" step="0.5" name="global_price_max_usd" id="sim-global-max" value="{{ old('global_price_max_usd', $analysis->global_price_max_usd ?? 70) }}" required class="botanical-input font-mono">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#44544A] mb-1.5">Asumsi Kurs USD &rarr; IDR <span class="text-[#C4623D]">*</span></label>
                    <input type="number" min="5000" step="100" name="exchange_rate_idr" id="sim-rate" value="{{ old('exchange_rate_idr', $analysis->exchange_rate_idr ?? 16000) }}" required class="botanical-input font-mono">
                </div>
            </div>

            <div class="mt-4 grid grid-cols-1 sm:grid-cols-3 gap-4 pt-4 border-t border-[#EFECE3]">
                <div>
                    <label class="block text-xs font-semibold text-[#44544A] mb-1.5">Marketplace Utama <span class="text-[#C4623D]">*</span></label>
                    <select name="primary_marketplace" required class="botanical-input">
                        @foreach ($marketplaces as $mp)
                            <option value="{{ $mp }}" @selected(old('primary_marketplace', $analysis->primary_marketplace) === $mp)>{{ $mp }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#44544A] mb-1.5">Link Kompetitor Global (Opsional)</label>
                    <input type="url" name="global_listing_url" value="{{ old('global_listing_url', $analysis->global_listing_url) }}" class="botanical-input" placeholder="https://etsy.com/listing/...">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#44544A] mb-1.5">Link Supplier Lokal (Opsional)</label>
                    <input type="url" name="local_supplier_url" value="{{ old('local_supplier_url', $analysis->local_supplier_url) }}" class="botanical-input" placeholder="https://tokopedia.com/...">
                </div>
            </div>
        </section>

        {{-- Section 3: Sinyal Tren & Kelangkaan --}}
        <section class="botanical-card p-6">
            <div class="flex items-center gap-3 pb-4 border-b border-[#EFECE3]">
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-[#1B4332] font-mono text-xs font-bold text-white">03</span>
                <div>
                    <h2 class="font-editorial text-lg font-bold text-[#1B4332]">Sinyal Permintaan, SEO &amp; Ketersediaan</h2>
                    <p class="text-xs text-[#6B7A71]">Data terstruktur dari Google Trends, riset keyword e-Rank, dan kelangkaan nursery lokal.</p>
                </div>
            </div>

            <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-[#44544A] mb-1.5">
                        Skor Google Trends (0–100): <span id="sim-trends-label" class="font-mono text-[#C4623D]">{{ old('google_trends_score', $analysis->google_trends_score ?? 70) }}</span>
                    </label>
                    <input type="range" min="0" max="100" name="google_trends_score" id="sim-trends" value="{{ old('google_trends_score', $analysis->google_trends_score ?? 70) }}"
                           class="w-full accent-[#1B4332] cursor-pointer mt-2">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#44544A] mb-1.5">Arah Tren Pasar <span class="text-[#C4623D]">*</span></label>
                    <select name="trend_direction" id="sim-trend-dir" required class="botanical-input">
                        <option value="surging" @selected(old('trend_direction', $analysis->trend_direction) === 'surging')>Naik Tajam (Surging)</option>
                        <option value="growing" @selected(old('trend_direction', $analysis->trend_direction) === 'growing')>Bertumbuh (Growing)</option>
                        <option value="stable" @selected(old('trend_direction', $analysis->trend_direction) === 'stable')>Stabil (Steady)</option>
                        <option value="seasonal" @selected(old('trend_direction', $analysis->trend_direction) === 'seasonal')>Musiman (Seasonal)</option>
                        <option value="declining" @selected(old('trend_direction', $analysis->trend_direction) === 'declining')>Menurun (Declining)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#44544A] mb-1.5">Est. Pencarian / Bulan</label>
                    <input type="number" min="0" name="monthly_search_volume" value="{{ old('monthly_search_volume', $analysis->monthly_search_volume ?? 8500) }}" required class="botanical-input font-mono">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#44544A] mb-1.5">Kompetisi Keyword (e-Rank) <span class="text-[#C4623D]">*</span></label>
                    <select name="keyword_competition" id="sim-competition" required class="botanical-input">
                        <option value="low" @selected(old('keyword_competition', $analysis->keyword_competition) === 'low')>Rendah (Celah Bagus)</option>
                        <option value="medium" @selected(old('keyword_competition', $analysis->keyword_competition) === 'medium')>Sedang</option>
                        <option value="high" @selected(old('keyword_competition', $analysis->keyword_competition) === 'high')>Tinggi (Sangat Padat)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#44544A] mb-1.5">Ketersediaan Stok Lokal <span class="text-[#C4623D]">*</span></label>
                    <select name="local_stock_status" id="sim-stock" required class="botanical-input">
                        <option value="endemic_rare" @selected(old('local_stock_status', $analysis->local_stock_status) === 'endemic_rare')>Sangat Langka / Endemik</option>
                        <option value="scarce" @selected(old('local_stock_status', $analysis->local_stock_status) === 'scarce')>Langka (Terbatas)</option>
                        <option value="moderate" @selected(old('local_stock_status', $analysis->local_stock_status) === 'moderate')>Sedang (Stabil)</option>
                        <option value="abundant" @selected(old('local_stock_status', $analysis->local_stock_status) === 'abundant')>Melimpah (Pasar Massal)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#44544A] mb-1.5">Status Workflow <span class="text-[#C4623D]">*</span></label>
                    <select name="workflow_status" required class="botanical-input">
                        <option value="draft" @selected(old('workflow_status', $analysis->workflow_status) === 'draft')>Draft Riset</option>
                        <option value="reviewed" @selected(old('workflow_status', $analysis->workflow_status) === 'reviewed')>Sudah Direview</option>
                        <option value="approved" @selected(old('workflow_status', $analysis->workflow_status) === 'approved')>Disetujui Sourcing</option>
                        <option value="archived" @selected(old('workflow_status', $analysis->workflow_status) === 'archived')>Diarsipkan</option>
                    </select>
                </div>
            </div>
        </section>

        {{-- Section 4: Media Bukti & Analisis Tertulis --}}
        <section class="botanical-card p-6">
            <div class="flex items-center gap-3 pb-4 border-b border-[#EFECE3]">
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-[#1B4332] font-mono text-xs font-bold text-white">04</span>
                <div>
                    <h2 class="font-editorial text-lg font-bold text-[#1B4332]">Lampiran Bukti &amp; Catatan Analis</h2>
                    <p class="text-xs text-[#6B7A71]">Unggah foto spesimen maupun tangkapan layar riset (opsional, maksimal 4MB/file).</p>
                </div>
            </div>

            <div class="mt-5 grid grid-cols-1 sm:grid-cols-3 gap-4">
                @foreach ([
                    ['input' => 'specimen_photo', 'col' => 'specimen_photo_path', 'title' => 'Foto Spesimen Tanaman', 'id' => 'prev-specimen'],
                    ['input' => 'marketplace_proof_photo', 'col' => 'marketplace_proof_photo_path', 'title' => 'Bukti e-Rank / Listing', 'id' => 'prev-market'],
                    ['input' => 'trend_chart_photo', 'col' => 'trend_chart_photo_path', 'title' => 'Grafik Google Trends', 'id' => 'prev-trends'],
                ] as $slot)
                    <label class="group flex flex-col justify-between rounded-2xl border border-dashed border-[#C9C1B0] bg-[#FCFBF8] p-3.5 text-center cursor-pointer hover:border-[#2D6A4F] transition">
                        <span class="text-xs font-semibold text-[#1B4332]">{{ $slot['title'] }}</span>
                        <div class="my-2.5 h-28 w-full overflow-hidden rounded-xl bg-[#EFECE3] flex items-center justify-center">
                            @if ($isEdit && $analysis->{$slot['col']})
                                <img id="{{ $slot['id'] }}" src="{{ asset('storage/' . $analysis->{$slot['col']}) }}" alt="{{ $slot['title'] }}" class="h-full w-full object-cover">
                            @else
                                <img id="{{ $slot['id'] }}" src="" alt="{{ $slot['title'] }}" class="hidden h-full w-full object-cover">
                                <span id="{{ $slot['id'] }}-placeholder" class="text-[11px] text-[#6B7A71] px-2">Klik untuk pilih gambar</span>
                            @endif
                        </div>
                        <span id="{{ $slot['id'] }}-name" class="text-[11px] text-[#6B7A71] truncate">PNG / JPG / WEBP</span>
                        <input type="file" name="{{ $slot['input'] }}" accept="image/*" data-preview-input="{{ $slot['id'] }}" class="sr-only">
                    </label>
                @endforeach
            </div>

            <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-[#44544A] mb-1.5">Keunggulan Kompetitif (USP)</label>
                    <textarea name="competitive_advantage" rows="3" class="botanical-input" placeholder="Misal: corak varigata stabil, genetik kultur jaringan lokal...">{{ old('competitive_advantage', $analysis->competitive_advantage) }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#44544A] mb-1.5">Catatan Risiko &amp; Karantina</label>
                    <textarea name="risk_notes" rows="3" class="botanical-input" placeholder="Misal: rentan busuk akar saat kelembapan tinggi, perlu CITES...">{{ old('risk_notes', $analysis->risk_notes) }}</textarea>
                </div>
            </div>

            <div class="mt-4">
                <label class="block text-xs font-semibold text-[#44544A] mb-1.5">Kesimpulan &amp; Analisis Keputusan <span class="text-[#C4623D]">*</span></label>
                <textarea name="summary_analysis" rows="4" required class="botanical-input" placeholder="Tuliskan ringkasan kelayakan, strategi harga, serta rekomendasi langkah tim selanjutnya...">{{ old('summary_analysis', $analysis->summary_analysis) }}</textarea>
            </div>

            <div class="mt-4 flex flex-wrap items-center justify-between gap-4 pt-4 border-t border-[#EFECE3]">
                <label class="inline-flex items-center gap-2 text-xs font-medium text-[#1B4332] cursor-pointer">
                    <input type="checkbox" name="is_watchlisted" value="1" @checked(old('is_watchlisted', $analysis->is_watchlisted))
                           class="rounded border-[#D8D2C5] text-[#C4623D] focus:ring-[#C4623D]">
                    <span>Tandai ke Watchlist Prioritas Tim</span>
                </label>

                <div class="flex items-center gap-2.5">
                    <a href="{{ $isEdit ? route('analyses.show', $analysis) : route('analyses.index') }}"
                       class="rounded-xl border border-[#D8D2C5] bg-white px-4 py-2.5 text-xs font-semibold text-[#5C6B61] hover:text-[#1B4332]">
                        Batal
                    </a>
                    <button type="submit" class="rounded-xl bg-[#1B4332] px-6 py-2.5 text-xs font-semibold text-white shadow-sm hover:bg-[#2D6A4F] transition">
                        {{ $isEdit ? 'Simpan Perubahan Analisis' : 'Publikasikan Hasil Riset' }}
                    </button>
                </div>
            </div>
        </section>
    </div>

    {{-- Right 4 Columns: Live Viability & Margin Simulator --}}
    <aside class="lg:col-span-4 lg:sticky lg:top-24 space-y-4">
        <div class="rounded-3xl bg-[#1B4332] text-[#F6F4EE] p-6 shadow-xl shadow-[#1B4332]/15">
            <div class="flex items-center justify-between text-[11px] font-semibold uppercase tracking-wider text-[#B7D3C4]">
                <span>Simulator Skor Real-Time</span>
                <span class="rounded-full bg-white/10 px-2.5 py-0.5 text-white">Live Preview</span>
            </div>

            <div class="mt-4">
                <div id="preview-plant-name" class="font-editorial text-xl font-bold leading-snug text-white">
                    {{ old('common_name', $analysis->common_name) ?: 'Nama Spesimen Baru' }}
                </div>
            </div>

            <div class="mt-5 flex items-end justify-between border-y border-white/15 py-5">
                <div>
                    <div class="text-xs text-[#C7DDD1]">Viability Score</div>
                    <div class="mt-1 flex items-baseline gap-1">
                        <span id="sim-score" class="font-mono text-5xl font-bold text-white tabular-nums">--</span>
                        <span class="font-mono text-sm text-[#B7D3C4]">/100</span>
                    </div>
                </div>
                <div id="sim-badge" class="rounded-full px-3 py-1 text-xs font-semibold bg-white/15 text-white">
                    Menghitung...
                </div>
            </div>

            <div class="mt-5 space-y-3 text-xs">
                <div class="flex items-center justify-between">
                    <span class="text-[#C7DDD1]">Est. Pendapatan Kotor</span>
                    <span id="sim-revenue" class="font-mono font-semibold text-white">Rp 0</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-[#C7DDD1]">Modal + Logistik</span>
                    <span id="sim-cost" class="font-mono font-semibold text-white">Rp 0</span>
                </div>
                <div class="flex items-center justify-between pt-2 border-t border-white/15">
                    <span class="text-[#C7DDD1]">Estimasi Net Profit</span>
                    <span id="sim-profit" class="font-mono text-sm font-bold text-emerald-300">Rp 0</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-[#C7DDD1]">Estimasi Gross Margin</span>
                    <span id="sim-margin" class="font-mono text-sm font-bold text-amber-300">0%</span>
                </div>
            </div>
        </div>

        <div class="botanical-card p-5 text-xs text-[#5C6B61] space-y-2">
            <div class="font-semibold text-[#1B4332]">Bobot Penilaian FloraMetrics</div>
            <div class="flex justify-between"><span>Margin Profit Bersih</span><span class="font-mono font-semibold">35%</span></div>
            <div class="flex justify-between"><span>Skor &amp; Arah Google Trends</span><span class="font-mono font-semibold">25%</span></div>
            <div class="flex justify-between"><span>Celah Kompetisi Keyword</span><span class="font-mono font-semibold">15%</span></div>
            <div class="flex justify-between"><span>Kelangkaan Stok Lokal</span><span class="font-mono font-semibold">15%</span></div>
            <div class="flex justify-between"><span>Ketahanan Pengiriman</span><span class="font-mono font-semibold">10%</span></div>
        </div>
    </aside>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const el = (id) => document.getElementById(id);
    const formatIdr = (n) => 'Rp ' + Math.round(n).toLocaleString('id-ID');

    function recalculate() {
        const name = el('sim-name')?.value?.trim() || 'Nama Spesimen Baru';
        el('preview-plant-name').textContent = name;

        const rate = Math.max(1000, parseFloat(el('sim-rate').value) || 16000);
        const localMin = parseFloat(el('sim-local-min').value) || 0;
        const localMax = parseFloat(el('sim-local-max').value) || 0;
        const logistics = Math.max(0, parseFloat(el('sim-logistics').value) || 0);
        const globalMin = parseFloat(el('sim-global-min').value) || 0;
        const globalMax = parseFloat(el('sim-global-max').value) || 0;

        const localAvg = (localMin + localMax) / 2;
        const globalAvg = (globalMin + globalMax) / 2;
        const revenueIdr = globalAvg * rate;
        const totalCost = localAvg + logistics;
        const netProfit = revenueIdr - totalCost;
        let marginPct = revenueIdr > 0 ? ((revenueIdr - totalCost) / revenueIdr) * 100 : 0;
        marginPct = Math.max(-100, Math.min(99.9, marginPct));

        const trends = parseInt(el('sim-trends').value, 10) || 0;
        el('sim-trends-label').textContent = trends;

        const trendDir = el('sim-trend-dir').value;
        const comp = el('sim-competition').value;
        const stock = el('sim-stock').value;
        const ship = el('sim-shipping').value;

        const marginScore = Math.max(0, Math.min(35, (marginPct / 75) * 35));
        const trendBonus = ({ surging: 5, growing: 3, stable: 1, seasonal: 0, declining: -4 })[trendDir] ?? 0;
        const demandScore = Math.max(0, Math.min(25, ((trends / 100) * 20) + trendBonus));
        const compScore = ({ low: 15, medium: 9.5, high: 4 })[comp] ?? 9.5;
        const stockScore = ({ endemic_rare: 15, scarce: 12, moderate: 8, abundant: 4.5 })[stock] ?? 8;
        const shipScore = ({ high: 10, medium: 6.5, low: 2.5 })[ship] ?? 6.5;

        const score = Math.max(0, Math.min(100, Math.round(marginScore + demandScore + compScore + stockScore + shipScore)));

        el('sim-score').textContent = score;
        el('sim-revenue').textContent = formatIdr(revenueIdr);
        el('sim-cost').textContent = formatIdr(totalCost);
        el('sim-profit').textContent = formatIdr(netProfit);
        el('sim-margin').textContent = marginPct.toFixed(1) + '%';

        const badge = el('sim-badge');
        if (score >= 72 && marginPct >= 35) {
            badge.textContent = 'Prioritas Ekspor';
            badge.className = 'rounded-full px-3 py-1 text-xs font-semibold bg-emerald-400 text-emerald-950';
        } else if (score >= 48 && marginPct >= 15) {
            badge.textContent = 'Watchlist Riset';
            badge.className = 'rounded-full px-3 py-1 text-xs font-semibold bg-amber-300 text-amber-950';
        } else {
            badge.textContent = 'Tahan / Marjin Tipis';
            badge.className = 'rounded-full px-3 py-1 text-xs font-semibold bg-rose-300 text-rose-950';
        }
    }

    ['sim-name', 'sim-rate', 'sim-local-min', 'sim-local-max', 'sim-logistics', 'sim-global-min', 'sim-global-max', 'sim-trends', 'sim-trend-dir', 'sim-competition', 'sim-stock', 'sim-shipping']
        .forEach(id => {
            const node = el(id);
            if (node) {
                node.addEventListener('input', recalculate);
                node.addEventListener('change', recalculate);
            }
        });

    recalculate();
});
</script>
@endpush
