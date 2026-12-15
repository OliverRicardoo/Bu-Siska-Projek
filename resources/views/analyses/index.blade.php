@extends('layouts.app')

@section('title', 'Katalog Riset Tanaman — FloraMetrics')

@section('content')
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-6">
        <div>
            <h1 class="font-editorial text-3xl font-bold text-[#1B4332]">Katalog Riset Spesimen</h1>
            <p class="mt-1 text-sm text-[#5C6B61]">Telusuri, saring, dan bandingkan seluruh tanaman yang telah dianalisis oleh tim.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('analyses.export', request()->query()) }}"
               class="inline-flex items-center gap-1.5 rounded-xl border border-[#D8D2C5] bg-white px-3.5 py-2 text-xs font-semibold text-[#1B4332] hover:border-[#2D6A4F] transition">
                Export CSV Terfilter
            </a>
            <div class="inline-flex rounded-xl border border-[#D8D2C5] bg-white p-1 text-xs font-semibold">
                <a href="{{ route('analyses.index', array_merge(request()->query(), ['view' => 'grid'])) }}"
                   class="rounded-lg px-3 py-1.5 transition {{ $viewMode === 'grid' ? 'bg-[#1B4332] text-white' : 'text-[#5C6B61] hover:text-[#1B4332]' }}">
                    Kartu
                </a>
                <a href="{{ route('analyses.index', array_merge(request()->query(), ['view' => 'table'])) }}"
                   class="rounded-lg px-3 py-1.5 transition {{ $viewMode === 'table' ? 'bg-[#1B4332] text-white' : 'text-[#5C6B61] hover:text-[#1B4332]' }}">
                    Tabel
                </a>
            </div>
        </div>
    </div>

    {{-- Filter Bar --}}
    <form method="GET" action="{{ route('analyses.index') }}" class="botanical-card p-4 mb-6">
        <input type="hidden" name="view" value="{{ $viewMode }}">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
            <div class="lg:col-span-2">
                <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari nama tanaman, ilmiah, asal, penginput..."
                       class="botanical-input">
            </div>

            <select name="category" class="botanical-input">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat }}" @selected(($filters['category'] ?? '') === $cat)>{{ $cat }}</option>
                @endforeach
            </select>

            <select name="recommendation" class="botanical-input">
                <option value="">Semua Rekomendasi</option>
                <option value="strong_buy" @selected(($filters['recommendation'] ?? '') === 'strong_buy')>Prioritas Ekspor</option>
                <option value="watchlist" @selected(($filters['recommendation'] ?? '') === 'watchlist')>Watchlist Riset</option>
                <option value="hold" @selected(($filters['recommendation'] ?? '') === 'hold')>Tahan / Marjin Tipis</option>
            </select>

            <select name="sort" class="botanical-input">
                <option value="score_desc" @selected(($filters['sort'] ?? 'score_desc') === 'score_desc')>Skor Tertinggi</option>
                <option value="margin_desc" @selected(($filters['sort'] ?? '') === 'margin_desc')>Margin Tertinggi</option>
                <option value="newest" @selected(($filters['sort'] ?? '') === 'newest')>Tanggal Terbaru</option>
                <option value="name_asc" @selected(($filters['sort'] ?? '') === 'name_asc')>Nama A–Z</option>
            </select>

            <div class="flex items-center gap-2">
                <button type="submit" class="flex-1 rounded-xl bg-[#1B4332] px-4 py-2.5 text-xs font-semibold text-white hover:bg-[#2D6A4F] transition">
                    Terapkan
                </button>
                <a href="{{ route('analyses.index', ['view' => $viewMode]) }}"
                   class="rounded-xl border border-[#D8D2C5] bg-[#FCFBF8] px-3 py-2.5 text-xs font-semibold text-[#5C6B61] hover:text-[#1B4332]">
                    Reset
                </a>
            </div>
        </div>

        <div class="mt-3 flex flex-wrap items-center justify-between gap-2 pt-3 border-t border-[#EFECE3] text-xs">
            <label class="inline-flex items-center gap-2 text-[#44544A] cursor-pointer">
                <input type="checkbox" name="watchlisted" value="1" @checked(!empty($filters['watchlisted'])) onchange="this.form.submit()"
                       class="rounded border-[#D8D2C5] text-[#1B4332] focus:ring-[#2D6A4F]">
                <span>Hanya tampilkan Watchlist Prioritas</span>
            </label>
            <div class="text-[#6B7A71]">Menampilkan <strong class="text-[#1B4332]">{{ $analyses->total() }}</strong> spesimen</div>
        </div>
    </form>

    @if ($analyses->isEmpty())
        <div class="botanical-card p-12 text-center">
            <h2 class="font-editorial text-xl font-bold text-[#1B4332]">Tidak ada spesimen yang cocok</h2>
            <p class="mt-1 text-sm text-[#6B7A71]">Coba ubah filter pencarian Anda atau tambahkan riset tanaman baru.</p>
            <a href="{{ route('analyses.create') }}" class="mt-4 inline-flex rounded-xl bg-[#C4623D] px-5 py-2.5 text-xs font-semibold text-white">
                + Tambah Riset Baru
            </a>
        </div>
    @elseif ($viewMode === 'table')
        <div class="botanical-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#EFECE3] text-xs">
                    <thead class="bg-[#EFECE3]/70 text-left text-[11px] font-semibold uppercase tracking-wider text-[#44544A]">
                        <tr>
                            <th class="px-4 py-3.5">Spesimen</th>
                            <th class="px-4 py-3.5">Kategori</th>
                            <th class="px-4 py-3.5">Harga Lokal</th>
                            <th class="px-4 py-3.5">Harga Global</th>
                            <th class="px-4 py-3.5">Margin</th>
                            <th class="px-4 py-3.5">Trends</th>
                            <th class="px-4 py-3.5">Skor</th>
                            <th class="px-4 py-3.5">Rekomendasi</th>
                            <th class="px-4 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EFECE3] bg-white">
                        @foreach ($analyses as $plant)
                            <tr class="hover:bg-[#FCFBF8] transition">
                                <td class="px-4 py-3">
                                    <a href="{{ route('analyses.show', $plant) }}" class="font-semibold text-sm text-[#1B4332] hover:text-[#C4623D]">
                                        {{ $plant->common_name }}
                                    </a>
                                    <div class="text-[11px] text-[#6B7A71]">{{ $plant->researcher_name }} · {{ $plant->research_date?->format('d/m/Y') }}</div>
                                </td>
                                <td class="px-4 py-3 text-[#44544A]">{{ $plant->category }}</td>
                                <td class="px-4 py-3 font-mono">
                                    Rp {{ number_format($plant->local_price_min_idr / 1000, 0) }}k–{{ number_format($plant->local_price_max_idr / 1000, 0) }}k
                                </td>
                                <td class="px-4 py-3 font-mono">
                                    ${{ number_format((float) $plant->global_price_min_usd, 0) }}–${{ number_format((float) $plant->global_price_max_usd, 0) }}
                                </td>
                                <td class="px-4 py-3 font-mono font-semibold text-emerald-800">
                                    {{ number_format((float) $plant->estimated_margin_pct, 1) }}%
                                </td>
                                <td class="px-4 py-3 font-mono">{{ $plant->google_trends_score }}/100</td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex h-7 w-10 items-center justify-center rounded-lg bg-[#1B4332] font-mono font-semibold text-white">
                                        {{ $plant->viability_score }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex items-center gap-1 rounded-full border px-2.5 py-0.5 text-[11px] font-semibold {{ $plant->recommendation_meta['badge_class'] }}">
                                        {{ $plant->recommendation_meta['label'] }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <a href="{{ route('analyses.show', $plant) }}" class="font-semibold text-[#2D6A4F] hover:underline mr-2">Detail</a>
                                    <a href="{{ route('analyses.edit', $plant) }}" class="font-semibold text-[#5C6B61] hover:underline">Edit</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @else
        {{-- Card Grid View + Multi-Select Comparison Helper --}}
        <form id="compareForm" method="GET" action="{{ route('analyses.compare') }}">
            <div class="mb-4 flex items-center justify-between rounded-xl border border-[#E6E1D6] bg-[#EFECE3]/70 px-4 py-2.5 text-xs">
                <span class="text-[#44544A]">Centang 2–4 tanaman untuk membandingkan kelayakan dan margin secara berdampingan.</span>
                <button type="submit" class="rounded-lg bg-[#1B4332] px-3.5 py-1.5 font-semibold text-white hover:bg-[#2D6A4F] transition">
                    Bandingkan Terpilih
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach ($analyses as $plant)
                    <div class="botanical-card botanical-card-hover overflow-hidden flex flex-col">
                        <div class="relative h-44 overflow-hidden">
                            @include('partials.specimen-visual', ['plant' => $plant])

                            <label class="absolute top-3 left-3 inline-flex items-center gap-1.5 rounded-full bg-white/92 backdrop-blur px-2.5 py-1 text-[11px] font-semibold text-[#1B4332] shadow-xs cursor-pointer">
                                <input type="checkbox" name="ids[]" value="{{ $plant->id }}" class="rounded border-[#D8D2C5] text-[#1B4332] focus:ring-[#2D6A4F]">
                                <span>Bandingkan</span>
                            </label>

                            <div class="absolute bottom-3 left-3 rounded-xl bg-[#1B4332]/92 backdrop-blur px-2.5 py-1 font-mono text-xs font-semibold text-white">
                                Skor {{ $plant->viability_score }}/100
                            </div>
                        </div>

                        <div class="p-5 flex-1 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between gap-2 text-[11px]">
                                    <span class="font-semibold uppercase tracking-wider text-[#6B7A71]">{{ $plant->category }}</span>
                                    <span class="inline-flex items-center gap-1 rounded-full border px-2 py-0.5 font-semibold {{ $plant->recommendation_meta['badge_class'] }}">
                                        {{ $plant->recommendation_meta['label'] }}
                                    </span>
                                </div>
                                <h2 class="mt-2 font-editorial text-lg font-bold text-[#1B4332] leading-snug">
                                    <a href="{{ route('analyses.show', $plant) }}" class="hover:text-[#C4623D] transition">{{ $plant->common_name }}</a>
                                </h2>
                                <div class="text-xs text-[#6B7A71] mt-0.5">
                                    {{ $plant->origin_region ?: 'Asal belum dicatat' }} · {{ $plant->primary_marketplace }}
                                </div>
                            </div>

                            <div class="mt-4 pt-3.5 border-t border-[#EFECE3] grid grid-cols-3 gap-2 text-xs">
                                <div>
                                    <div class="text-[10px] uppercase text-[#6B7A71]">Lokal</div>
                                    <div class="font-mono font-semibold text-[#1A241E]">Rp {{ number_format($plant->average_local_price_idr / 1000, 0) }}k</div>
                                </div>
                                <div>
                                    <div class="text-[10px] uppercase text-[#6B7A71]">Global</div>
                                    <div class="font-mono font-semibold text-[#1A241E]">${{ number_format($plant->average_global_price_usd, 0) }}</div>
                                </div>
                                <div>
                                    <div class="text-[10px] uppercase text-[#6B7A71]">Margin</div>
                                    <div class="font-mono font-semibold text-emerald-800">{{ number_format((float) $plant->estimated_margin_pct, 1) }}%</div>
                                </div>
                            </div>

                            <div class="mt-4 flex items-center justify-between gap-2 text-xs">
                                <span class="text-[11px] text-[#6B7A71]">Oleh {{ $plant->researcher_name }}</span>
                                <a href="{{ route('analyses.show', $plant) }}" class="font-semibold text-[#1B4332] hover:text-[#C4623D]">
                                    Buka Dossier &rarr;
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </form>
    @endif

    <div class="mt-8">
        {{ $analyses->links() }}
    </div>
@endsection
