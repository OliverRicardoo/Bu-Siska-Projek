@extends('layouts.app')

@section('title', 'Matriks Peluang 4-Kuadran — FloraMetrics')

@section('content')
    <div class="mb-6">
        <h1 class="font-editorial text-3xl font-bold text-[#1B4332]">Matriks Peluang 4-Kuadran</h1>
        <p class="mt-1 text-sm text-[#5C6B61]">Pemetaan komoditas tanaman berdasarkan <strong>Skor Permintaan Google Trends</strong> (sumbu X) vs <strong>Estimasi Margin Profit %</strong> (sumbu Y).</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-6">
        <div class="lg:col-span-8 botanical-card p-6">
            <div class="h-96 relative">
                <canvas id="quadrantChart"></canvas>
            </div>
        </div>

        <div class="lg:col-span-4 space-y-3">
            <div class="botanical-card p-4 border-l-4 border-l-[#1B4332]">
                <div class="text-xs font-bold uppercase tracking-wider text-[#1B4332]">Kuadran I · Bintang Ekspor</div>
                <p class="mt-1 text-xs text-[#5C6B61]">Trends &ge; 65 &amp; Margin &ge; 45%. Prioritas utama untuk pembesaran stok dan kampanye pasar global.</p>
            </div>
            <div class="botanical-card p-4 border-l-4 border-l-amber-500">
                <div class="text-xs font-bold uppercase tracking-wider text-amber-800">Kuadran II · Niche Margin Tinggi</div>
                <p class="mt-1 text-xs text-[#5C6B61]">Trends &lt; 65 &amp; Margin &ge; 45%. Cocok untuk penjualan kolektor spesialis dengan margin tebal.</p>
            </div>
            <div class="botanical-card p-4 border-l-4 border-l-sky-600">
                <div class="text-xs font-bold uppercase tracking-wider text-sky-900">Kuadran III · Volume Cepat</div>
                <p class="mt-1 text-xs text-[#5C6B61]">Trends &ge; 65 &amp; Margin &lt; 45%. Permintaan tinggi, efisienkan biaya packing atau jual sistem bundling.</p>
            </div>
            <div class="botanical-card p-4 border-l-4 border-l-[#C4623D]">
                <div class="text-xs font-bold uppercase tracking-wider text-[#C4623D]">Kuadran IV · Evaluasi Ulang</div>
                <p class="mt-1 text-xs text-[#5C6B61]">Trends &lt; 65 &amp; Margin &lt; 45%. Sebaiknya fokuskan ke pasar domestik atau cari supplier lebih murah.</p>
            </div>
        </div>
    </div>

    <div class="botanical-card p-6">
        <h2 class="font-editorial text-lg font-bold text-[#1B4332] mb-4">Klasifikasi Spesimen per Kuadran</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 text-xs">
            @foreach ($analyses as $plant)
                @php
                    $isHighTrend = $plant->google_trends_score >= 65;
                    $isHighMargin = (float) $plant->estimated_margin_pct >= 45;
                    $quadrant = match (true) {
                        $isHighTrend && $isHighMargin => 'Bintang Ekspor',
                        !$isHighTrend && $isHighMargin => 'Niche Margin Tinggi',
                        $isHighTrend && !$isHighMargin => 'Volume Cepat',
                        default => 'Evaluasi Ulang',
                    };
                @endphp
                <a href="{{ route('analyses.show', $plant) }}" class="rounded-2xl border border-[#E6E1D6] bg-[#FCFBF8] p-4 hover:border-[#2D6A4F] transition">
                    <div class="text-[10px] font-bold uppercase tracking-wider text-[#C4623D]">{{ $quadrant }}</div>
                    <div class="mt-1 font-semibold text-sm text-[#1B4332]">{{ $plant->common_name }}</div>
                    <div class="mt-2 flex justify-between font-mono text-[11px] text-[#5C6B61]">
                        <span>Trends: {{ $plant->google_trends_score }}</span>
                        <span>Margin: {{ number_format((float) $plant->estimated_margin_pct, 1) }}%</span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const items = @json($analyses->values());
    const ctx = document.getElementById('quadrantChart');
    if (ctx && window.Chart) {
        const quadrantLines = {
            id: 'quadrantLines',
            beforeDraw(chart) {
                const { ctx, chartArea: { left, right, top, bottom }, scales: { x, y } } = chart;
                const midX = x.getPixelForValue(65);
                const midY = y.getPixelForValue(45);
                ctx.save();
                ctx.strokeStyle = '#B7C9BE';
                ctx.setLineDash([6, 6]);
                ctx.lineWidth = 1.5;
                ctx.beginPath();
                ctx.moveTo(midX, top);
                ctx.lineTo(midX, bottom);
                ctx.moveTo(left, midY);
                ctx.lineTo(right, midY);
                ctx.stroke();
                ctx.restore();
            }
        };

        new Chart(ctx, {
            type: 'scatter',
            data: {
                datasets: [{
                    label: 'Spesimen',
                    data: items.map(p => ({
                        x: p.google_trends_score,
                        y: parseFloat(p.estimated_margin_pct),
                        name: p.common_name,
                        score: p.viability_score,
                        url: `/analyses/${p.id}`,
                    })),
                    backgroundColor: items.map(p => p.recommendation === 'strong_buy' ? '#1B4332' : (p.recommendation === 'watchlist' ? '#D97706' : '#C4623D')),
                    pointRadius: 8,
                    pointHoverRadius: 10,
                }]
            },
            plugins: [quadrantLines],
            options: {
                responsive: true,
                maintainAspectRatio: false,
                onClick: (_e, elements) => {
                    if (elements.length > 0) {
                        const raw = elements[0].element.$context.raw;
                        if (raw?.url) window.location.href = raw.url;
                    }
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: (c) => `${c.raw.name} — Trends: ${c.raw.x} · Margin: ${c.raw.y}% · Skor: ${c.raw.score}`
                        }
                    }
                },
                scales: {
                    x: { title: { display: true, text: 'Google Trends Score (0–100)' }, min: 0, max: 100, grid: { color: '#EFECE3' } },
                    y: { title: { display: true, text: 'Estimasi Margin Profit (%)' }, min: 0, max: 100, grid: { color: '#EFECE3' } }
                }
            }
        });
    }
});
</script>
@endpush
