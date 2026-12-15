<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'FloraMetrics — Botanical Market Intelligence')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-[#F6F4EE] text-[#1A241E]">
    <header class="sticky top-0 z-40 border-b border-[#E6E1D6] bg-[#F6F4EE]/92 backdrop-blur-md">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between gap-4">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#1B4332] text-[#F6F4EE] shadow-sm transition group-hover:bg-[#2D6A4F]">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
                            <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
                        </svg>
                    </div>
                    <div>
                        <div class="font-editorial text-lg font-bold tracking-tight text-[#1B4332] leading-none">FloraMetrics</div>
                        <div class="text-[11px] font-medium tracking-wider uppercase text-[#6B7A71] mt-0.5">Botanical Intelligence</div>
                    </div>
                </a>

                <nav class="hidden md:flex items-center gap-1 rounded-full border border-[#E6E1D6] bg-[#EFECE3] p-1">
                    @php
                        $navItems = [
                            ['route' => 'dashboard', 'match' => 'dashboard', 'label' => 'Ringkasan'],
                            ['route' => 'analyses.index', 'match' => 'analyses.index', 'label' => 'Katalog Riset'],
                            ['route' => 'analyses.matrix', 'match' => 'analyses.matrix', 'label' => 'Matriks Peluang'],
                            ['route' => 'analyses.compare', 'match' => 'analyses.compare', 'label' => 'Bandingkan'],
                        ];
                    @endphp
                    @foreach ($navItems as $item)
                        @php $active = request()->routeIs($item['match']); @endphp
                        <a href="{{ route($item['route']) }}"
                           class="rounded-full px-4 py-1.5 text-sm font-medium transition {{ $active ? 'bg-[#1B4332] text-[#F6F4EE] shadow-xs' : 'text-[#44544A] hover:text-[#1B4332] hover:bg-white/60' }}">
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>

                <div class="flex items-center gap-2.5">
                    <a href="{{ route('analyses.create') }}"
                       class="inline-flex items-center gap-1.5 rounded-xl bg-[#C4623D] px-3.5 py-2 text-sm font-semibold text-white shadow-xs transition hover:bg-[#AD512E]">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <path d="M12 5v14M5 12h14"/>
                        </svg>
                        <span class="hidden sm:inline">Lab Riset Baru</span>
                        <span class="sm:hidden">Baru</span>
                    </a>

                    @auth
                        <div class="hidden sm:flex items-center gap-2.5 rounded-xl border border-[#E6E1D6] bg-white px-3 py-1.5">
                            <div class="flex h-7 w-7 items-center justify-center rounded-lg bg-[#D8E8DF] text-xs font-bold text-[#1B4332]">
                                {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                            </div>
                            <div class="leading-tight">
                                <div class="text-xs font-semibold text-[#1A241E]">{{ auth()->user()->name }}</div>
                                <div class="text-[10px] text-[#6B7A71]">{{ auth()->user()->role_label }}</div>
                            </div>
                            <form method="POST" action="{{ route('logout') }}" class="ml-1">
                                @csrf
                                <button type="submit" title="Keluar" class="rounded-lg p-1 text-[#7D6E63] hover:bg-rose-50 hover:text-rose-700 transition">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                                        <polyline points="16 17 21 12 16 7"/>
                                        <line x1="21" y1="12" x2="9" y2="12"/>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    @endauth
                </div>
            </div>

            {{-- Mobile navigation strip --}}
            <div class="flex md:hidden items-center gap-1.5 overflow-x-auto pb-2.5 pt-1 text-xs">
                @foreach ($navItems as $item)
                    @php $active = request()->routeIs($item['match']); @endphp
                    <a href="{{ route($item['route']) }}"
                       class="whitespace-nowrap rounded-full px-3 py-1 font-medium {{ $active ? 'bg-[#1B4332] text-white' : 'bg-[#EFECE3] text-[#44544A]' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
                @auth
                    <form method="POST" action="{{ route('logout') }}" class="ml-auto">
                        @csrf
                        <button type="submit" class="whitespace-nowrap rounded-full bg-rose-50 px-3 py-1 font-medium text-rose-700">Keluar</button>
                    </form>
                @endauth
            </div>
        </div>
    </header>

    <main class="flex-1 mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
        @if (session('success'))
            <div class="mb-6 flex items-center justify-between gap-3 rounded-xl border border-emerald-300 bg-emerald-50/90 px-4 py-3 text-sm font-medium text-emerald-950 shadow-xs">
                <div class="flex items-center gap-2.5">
                    <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-emerald-600 text-white">
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                    </span>
                    <span>{{ session('success') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-emerald-700 hover:text-emerald-950 text-xs font-semibold">Tutup</button>
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-rose-300 bg-rose-50 px-4 py-3 text-sm text-rose-900">
                <div class="font-semibold mb-1">Periksa kembali beberapa input berikut:</div>
                <ul class="list-disc pl-5 space-y-0.5 text-xs">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="border-t border-[#E6E1D6] bg-[#EFECE3]/60 py-5 text-xs text-[#6B7A71]">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-2">
            <div><strong class="text-[#1B4332]">FloraMetrics</strong> — Platform Riset Pasar &amp; Viabilitas Ekspor Tanaman Hias Indonesia.</div>
            <div class="font-mono">Laravel {{ app()->version() }} · PHP {{ PHP_VERSION }}</div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
