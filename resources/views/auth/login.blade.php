<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — FloraMetrics</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=JetBrains+Mono:wght@400;500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F6F4EE] text-[#1A241E] flex items-center justify-center p-4 sm:p-8">
    <div class="w-full max-w-5xl grid grid-cols-1 lg:grid-cols-12 rounded-3xl overflow-hidden border border-[#E6E1D6] bg-white shadow-xl shadow-[#1B4332]/8">
        {{-- Left Editorial Botanical Panel --}}
        <div class="lg:col-span-6 bg-[#1B4332] text-[#F6F4EE] p-8 sm:p-10 flex flex-col justify-between relative overflow-hidden">
            <div class="absolute -right-14 -bottom-16 h-64 w-64 rounded-full bg-[#2D6A4F]/50 blur-2xl pointer-events-none"></div>
            <div class="absolute right-8 top-8 opacity-15 pointer-events-none">
                <svg class="h-44 w-44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1">
                    <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
                    <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
                </svg>
            </div>

            <div class="relative z-10">
                <div class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1 text-xs font-medium tracking-wide">
                    <span class="h-2 w-2 rounded-full bg-emerald-300"></span>
                    Botanical Market &amp; Export Intelligence
                </div>
                <h1 class="mt-6 font-editorial text-3xl sm:text-4xl font-bold leading-tight">
                    Riset Tanaman Berbasis Skor Viabilitas &amp; Margin Nyata.
                </h1>
                <p class="mt-4 text-sm leading-relaxed text-[#D8E8DF]">
                    FloraMetrics membantu tim riset mengevaluasi tren permintaan global, kalkulasi arbitrase harga IDR–USD, risiko karantina, hingga kesiapan ekspor dalam satu ruang kerja terstruktur.
                </p>
            </div>

            <div class="relative z-10 mt-8 grid grid-cols-3 gap-3 border-t border-white/15 pt-6 text-xs">
                <div>
                    <div class="font-mono text-lg font-semibold text-emerald-300">0–100</div>
                    <div class="text-[#C7DDD1] mt-0.5">Viability Engine</div>
                </div>
                <div>
                    <div class="font-mono text-lg font-semibold text-emerald-300">5-Axis</div>
                    <div class="text-[#C7DDD1] mt-0.5">Radar Spesimen</div>
                </div>
                <div>
                    <div class="font-mono text-lg font-semibold text-emerald-300">CSV</div>
                    <div class="text-[#C7DDD1] mt-0.5">Laporan Siap Ekspor</div>
                </div>
            </div>
        </div>

        {{-- Right Login Form --}}
        <div class="lg:col-span-6 p-8 sm:p-10 flex flex-col justify-center">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-editorial text-2xl font-bold text-[#1B4332]">Masuk ke Workspace</h2>
                    <p class="mt-1 text-sm text-[#6B7A71]">Gunakan akun peneliti Anda atau coba akun demo.</p>
                </div>
            </div>

            @if ($errors->any())
                <div class="mt-4 rounded-xl border border-rose-300 bg-rose-50 px-3.5 py-2.5 text-xs text-rose-800">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.attempt') }}" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-[#44544A] mb-1.5">Email Peneliti</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus placeholder="nadia@florametrics.test" class="botanical-input">
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-[#44544A] mb-1.5">Kata Sandi</label>
                    <input id="password" name="password" type="password" required placeholder="••••••••" class="botanical-input">
                </div>

                <div class="flex items-center justify-between text-xs">
                    <label class="inline-flex items-center gap-2 text-[#44544A] cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded border-[#D8D2C5] text-[#1B4332] focus:ring-[#2D6A4F]">
                        <span>Ingat sesi saya</span>
                    </label>
                    <a href="{{ route('register') }}" class="font-semibold text-[#C4623D] hover:underline">Daftar Peneliti Baru</a>
                </div>

                <button type="submit" class="w-full rounded-xl bg-[#1B4332] px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#2D6A4F]">
                    Masuk ke FloraMetrics
                </button>
            </form>

            <div class="mt-6 rounded-2xl border border-[#E6E1D6] bg-[#FCFBF8] p-4">
                <div class="text-[11px] font-semibold uppercase tracking-wider text-[#6B7A71] mb-2">Akses Cepat Akun Tim Riset (Demo)</div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                    <button type="button" onclick="fillDemo('nadia@florametrics.test', 'password')"
                            class="text-left rounded-xl border border-[#E6E1D6] bg-white px-3 py-2 text-xs hover:border-[#2D6A4F] transition">
                        <div class="font-semibold text-[#1B4332]">Nadia Kusuma</div>
                        <div class="text-[11px] text-[#6B7A71]">Lead Analyst · Demo</div>
                    </button>
                    <button type="button" onclick="fillDemo('dimas@florametrics.test', 'password')"
                            class="text-left rounded-xl border border-[#E6E1D6] bg-white px-3 py-2 text-xs hover:border-[#2D6A4F] transition">
                        <div class="font-semibold text-[#1B4332]">Dimas Pratama</div>
                        <div class="text-[11px] text-[#6B7A71]">Researcher · Demo</div>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function fillDemo(email, pass) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = pass;
        }
    </script>
</body>
</html>
