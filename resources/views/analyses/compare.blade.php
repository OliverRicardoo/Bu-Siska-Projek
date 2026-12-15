@extends('layouts.app')

@section('title', 'Bandingkan Spesimen — FloraMetrics')

@section('content')
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-6">
        <div>
            <h1 class="font-editorial text-3xl font-bold text-[#1B4332]">Perbandingan Spesimen Berdampingan</h1>
            <p class="mt-1 text-sm text-[#5C6B61]">Evaluasi hingga 4 kandidat tanaman sekaligus untuk menentukan prioritas modal sourcing.</p>
        </div>
    </div>

    {{-- Specimen Selector --}}
    <form method="GET" action="{{ route('analyses.compare') }}" class="botanical-card p-5 mb-6">
        <div class="text-xs font-semibold uppercase tracking-wider text-[#6B7A71] mb-3">Pilih Spesimen (Maksimal 4)</div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2.5">
            @foreach ($allPlants as $option)
                <label class="flex items-center gap-2.5 rounded-xl border border-[#E6E1D6] bg-[#FCFBF8] px-3 py-2 text-xs cursor-pointer hover:border-[#2D6A4F]">
                    <input type="checkbox" name="ids[]" value="{{ $option->id }}"
                           @checked($selected->contains('id', $option->id))
                           class="rounded border-[#D8D2C5] text-[#1B4332] focus:ring-[#2D6A4F]">
                    <span class="truncate font-medium text-[#1A241E]">{{ $option->common_name }}</span>
                    <span class="ml-auto font-mono text-[11px] font-semibold text-[#2D6A4F]">{{ $option->viability_score }}</span>
                </label>
            @endforeach
        </div>
        <div class="mt-4 flex justify-end">
            <button type="submit" class="rounded-xl bg-[#1B4332] px-5 py-2 text-xs font-semibold text-white hover:bg-[#2D6A4F] transition">
                Perbarui Perbandingan
            </button>
        </div>
    </form>

    @if ($selected->isNotEmpty())
        <div class="botanical-card p-6 mb-6">
            <h2 class="font-editorial text-lg font-bold text-[#1B4332] mb-4">Grafik Skor, Margin &amp; Google Trends</h2>
            <div class="h-72 relative">
                <canvas id="compareChart"></canvas>
            </div>
        </div>

        <div class="botanical-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#EFECE3] text-xs">
                    <thead class="bg-[#EFECE3]/80">
                        <tr>
                            <th class="px-5 py-4 text-left font-semibold uppercase tracking-wider text-[#44544A]">Metrik Pembanding</th>
                            @foreach ($selected as $plant)
                                <th class="px-5 py-4 text-left">
                                    <a href="{{ route('analyses.show', $plant) }}" class="font-editorial text-base font-bold text-[#1B4332] hover:text-[#C4623D]">
                                        {{ $plant->common_name }}
                                    </a>
                                    <div class="text-[11px] font-normal text-[#6B7A71]">{{ $plant->category }}</div>
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EFECE3] bg-white">
                        <tr>
                            <td class="px-5 py-3.5 font-semibold text-[#44544A]">Viability Score</td>
                            @foreach ($selected as $plant)
                                <td class="px-5 py-3.5 font-mono text-lg font-bold text-[#1B4332]">{{ $plant->viability_score }}/100</td>
                            @endforeach
                        </tr>
                        <tr>
                            <td class="px-5 py-3.5 font-semibold text-[#44544A]">Rekomendasi</td>
                            @foreach ($selected as $plant)
                                <td class="px-5 py-3.5">
                                    <span class="inline-flex rounded-full border px-2.5 py-0.5 text-[11px] font-semibold {{ $plant->recommendation_meta['badge_class'] }}">
                                        {{ $plant->recommendation_meta['label'] }}
                                    </span>
                                </td>
                            @endforeach
                        </tr>
                        <tr>
                            <td class="px-5 py-3.5 font-semibold text-[#44544A]">Estimasi Gross Margin</td>
                            @foreach ($selected as $plant)
                                <td class="px-5 py-3.5 font-mono font-semibold text-emerald-800">{{ number_format((float) $plant->estimated_margin_pct, 1) }}%</td>
                            @endforeach
                        </tr>
                        <tr>
                            <td class="px-5 py-3.5 font-semibold text-[#44544A]">Net Profit / Unit</td>
                            @foreach ($selected as $plant)
                                <td class="px-5 py-3.5 font-mono font-semibold text-[#C4623D]">Rp {{ number_format($plant->estimated_net_profit_idr, 0, ',', '.') }}</td>
                            @endforeach
                        </tr>
                        <tr>
                            <td class="px-5 py-3.5 font-semibold text-[#44544A]">Modal Lokal Rata-Rata</td>
                            @foreach ($selected as $plant)
                                <td class="px-5 py-3.5 font-mono">Rp {{ number_format($plant->average_local_price_idr, 0, ',', '.') }}</td>
                            @endforeach
                        </tr>
                        <tr>
                            <td class="px-5 py-3.5 font-semibold text-[#44544A]">Harga Global Rata-Rata</td>
                            @foreach ($selected as $plant)
                                <td class="px-5 py-3.5 font-mono">${{ number_format($plant->average_global_price_usd, 2) }} ({{ $plant->primary_marketplace }})</td>
                            @endforeach
                        </tr>
                        <tr>
                            <td class="px-5 py-3.5 font-semibold text-[#44544A]">Google Trends &amp; Arah</td>
                            @foreach ($selected as $plant)
                                <td class="px-5 py-3.5">{{ $plant->google_trends_score }}/100 · {{ $plant->trend_direction_label }}</td>
                            @endforeach
                        </tr>
                        <tr>
                            <td class="px-5 py-3.5 font-semibold text-[#44544A]">Kompetisi Keyword</td>
                            @foreach ($selected as $plant)
                                <td class="px-5 py-3.5">{{ $plant->competition_label }}</td>
                            @endforeach
                        </tr>
                        <tr>
                            <td class="px-5 py-3.5 font-semibold text-[#44544A]">Stok Lokal</td>
                            @foreach ($selected as $plant)
                                <td class="px-5 py-3.5">{{ $plant->stock_status_label }}</td>
                            @endforeach
                        </tr>
                        <tr>
                            <td class="px-5 py-3.5 font-semibold text-[#44544A]">Ketahanan Kirim</td>
                            @foreach ($selected as $plant)
                                <td class="px-5 py-3.5">{{ $plant->shipping_label }}</td>
                            @endforeach
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const plants = @json($selected->values());
    const ctx = document.getElementById('compareChart');
    if (ctx && window.Chart && plants.length > 0) {
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: plants.map(p => p.common_name),
                datasets: [
                    {
                        label: 'Viability Score',
                        data: plants.map(p => p.viability_score),
                        backgroundColor: '#1B4332',
                        borderRadius: 6,
                    },
                    {
                        label: 'Margin (%)',
                        data: plants.map(p => parseFloat(p.estimated_margin_pct)),
                        backgroundColor: '#C4623D',
                        borderRadius: 6,
                    },
                    {
                        label: 'Google Trends',
                        data: plants.map(p => p.google_trends_score),
                        backgroundColor: '#D97706',
                        borderRadius: 6,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true, max: 100, grid: { color: '#EFECE3' } },
                    x: { grid: { display: false } }
                }
            }
        });
    }
});
</script>
@endpush
