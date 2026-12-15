<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Peneliti — FloraMetrics</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F6F4EE] text-[#1A241E] flex items-center justify-center p-4 sm:p-8">
    <div class="w-full max-w-lg rounded-3xl border border-[#E6E1D6] bg-white p-8 shadow-xl shadow-[#1B4332]/8">
        <div class="flex items-center justify-between">
            <div>
                <div class="text-xs font-semibold uppercase tracking-wider text-[#C4623D]">FloraMetrics Lab</div>
                <h1 class="mt-1 font-editorial text-2xl font-bold text-[#1B4332]">Registrasi Tim Riset</h1>
            </div>
            <a href="{{ route('login') }}" class="text-xs font-semibold text-[#2D6A4F] hover:underline">Sudah punya akun?</a>
        </div>

        @if ($errors->any())
            <div class="mt-4 rounded-xl border border-rose-300 bg-rose-50 px-3.5 py-2.5 text-xs text-rose-800">
                <ul class="list-disc pl-4 space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register.store') }}" class="mt-6 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#44544A] mb-1.5">Nama Lengkap</label>
                <input name="name" type="text" value="{{ old('name') }}" required class="botanical-input" placeholder="Misal: Arif Budiman">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-[#44544A] mb-1.5">Email</label>
                <input name="email" type="email" value="{{ old('email') }}" required class="botanical-input" placeholder="arif@florametrics.test">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#44544A] mb-1.5">Peran Tim</label>
                    <select name="role" class="botanical-input">
                        <option value="researcher" @selected(old('role') === 'researcher')>Market Researcher</option>
                        <option value="lead_analyst" @selected(old('role') === 'lead_analyst')>Lead Botanical Analyst</option>
                        <option value="sourcing_specialist" @selected(old('role') === 'sourcing_specialist')>Sourcing &amp; Export</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#44544A] mb-1.5">Fokus Komoditas</label>
                    <input name="specialty" type="text" value="{{ old('specialty') }}" class="botanical-input" placeholder="Aroid / Variegata">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#44544A] mb-1.5">Kata Sandi</label>
                    <input name="password" type="password" required class="botanical-input" placeholder="Min. 6 karakter">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#44544A] mb-1.5">Konfirmasi Sandi</label>
                    <input name="password_confirmation" type="password" required class="botanical-input" placeholder="Ulangi kata sandi">
                </div>
            </div>

            <button type="submit" class="w-full rounded-xl bg-[#1B4332] px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#2D6A4F]">
                Buat Akun &amp; Masuk
            </button>
        </form>
    </div>
</body>
</html>
