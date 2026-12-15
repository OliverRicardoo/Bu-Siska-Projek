@php
    $palette = match ($plant->category) {
        'Anthurium' => 'from-[#18392B] via-[#244F3D] to-[#3B6B54]',
        'Variegata' => 'from-[#224636] via-[#2F624B] to-[#5F8D73]',
        'Hoya' => 'from-[#2B4639] via-[#3D604E] to-[#748E63]',
        'Caudex & Succulent' => 'from-[#523F31] via-[#6E5644] to-[#987654]',
        'Orchid' => 'from-[#352C4C] via-[#4C3F6D] to-[#6E5A8A]',
        'Fern & Moss' => 'from-[#19443C] via-[#276156] to-[#4A7C70]',
        'Carnivorous' => 'from-[#4B2E2B] via-[#6D413B] to-[#995C4C]',
        default => 'from-[#1B4332] via-[#275A44] to-[#40775E]',
    };
@endphp

@if ($plant->specimen_photo_path)
    <img src="{{ asset('storage/' . $plant->specimen_photo_path) }}"
         alt="{{ $plant->common_name }}"
         class="{{ $class ?? 'h-full w-full object-cover' }}">
@else
    <div class="{{ $class ?? 'h-full w-full' }} bg-gradient-to-br {{ $palette }} flex flex-col items-center justify-center p-4 text-white/95 relative overflow-hidden">
        <div class="absolute -right-8 -top-8 h-28 w-28 rounded-full bg-white/8 blur-xl"></div>
        <div class="absolute -left-6 -bottom-6 h-24 w-24 rounded-full bg-black/15 blur-xl"></div>

        @switch($plant->category)
            @case('Anthurium')
                {{-- Velvet heart-shaped Anthurium leaf with distinct silver venation --}}
                <svg class="h-20 w-20 opacity-90 drop-shadow-sm" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M32 56C22 46 13 36 13 24c0-7.5 5.5-13 12.5-13 3.2 0 5.5 1.5 6.5 3.6 1-2.1 3.3-3.6 6.5-3.6C45.5 11 51 16.5 51 24c0 12-9 22-19 32Z" fill="currentColor" fill-opacity="0.18"/>
                    <path d="M32 15v40"/>
                    <path d="M32 24l-11-5M32 32l-13-4M32 40l-9-3M32 24l11-5M32 32l13-4M32 40l9-3"/>
                </svg>
                @break

            @case('Variegata')
                {{-- Fenestrated Monstera leaf with variegation sector --}}
                <svg class="h-20 w-20 opacity-90 drop-shadow-sm" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M32 54V20"/>
                    <path d="M32 10c-11 0-19 8-19 19 0 7 4 13 10 16l9-4V10Z" fill="currentColor" fill-opacity="0.34"/>
                    <path d="M32 10c11 0 19 8 19 19 0 7-4 13-10 16l-9-4V10Z" fill="currentColor" fill-opacity="0.14"/>
                    <path d="M16 25h7M15 33h8M41 25h7M41 33h8"/>
                </svg>
                @break

            @case('Hoya')
                {{-- Trailing vine with waxy leaves & star cluster --}}
                <svg class="h-20 w-20 opacity-90 drop-shadow-sm" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 14c10 6 16 14 20 26 3 9 9 12 16 12"/>
                    <ellipse cx="21" cy="24" rx="7" ry="4" transform="rotate(-30 21 24)" fill="currentColor" fill-opacity="0.22"/>
                    <ellipse cx="33" cy="27" rx="7" ry="4" transform="rotate(25 33 27)" fill="currentColor" fill-opacity="0.22"/>
                    <ellipse cx="29" cy="40" rx="7" ry="4" transform="rotate(-25 29 40)" fill="currentColor" fill-opacity="0.22"/>
                    <circle cx="47" cy="22" r="2.2" fill="currentColor"/><circle cx="52" cy="26" r="2" fill="currentColor"/><circle cx="44" cy="28" r="2" fill="currentColor"/>
                </svg>
                @break

            @case('Caudex & Succulent')
                {{-- Stephania caudex bulb with peltate shield leaves --}}
                <svg class="h-20 w-20 opacity-90 drop-shadow-sm" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                    <ellipse cx="32" cy="44" rx="14" ry="10" fill="currentColor" fill-opacity="0.24"/>
                    <path d="M32 34c0-10-4-16-10-19M32 34c2-11 6-17 12-19"/>
                    <circle cx="20" cy="15" r="7" fill="currentColor" fill-opacity="0.2"/>
                    <circle cx="44" cy="16" r="6" fill="currentColor" fill-opacity="0.2"/>
                    <path d="M24 53c3 2 13 2 16 0"/>
                </svg>
                @break

            @case('Orchid')
                {{-- Jewel Orchid symmetry petals & gold-vein foliage --}}
                <svg class="h-20 w-20 opacity-90 drop-shadow-sm" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M32 54V26"/>
                    <path d="M32 12c4 5 4 10 0 14-4-4-4-9 0-14Z" fill="currentColor" fill-opacity="0.25"/>
                    <path d="M18 22c6-2 11 1 14 5-5 2-11 0-14-5Z" fill="currentColor" fill-opacity="0.2"/>
                    <path d="M46 22c-6-2-11 1-14 5 5 2 11 0 14-5Z" fill="currentColor" fill-opacity="0.2"/>
                    <path d="M32 42c-8 0-13-4-13-9 6 0 13 4 13 9ZM32 42c8 0 13-4 13-9-6 0-13 4-13 9Z" fill="currentColor" fill-opacity="0.16"/>
                </svg>
                @break

            @case('Fern & Moss')
                {{-- Pinnate fern frond --}}
                <svg class="h-20 w-20 opacity-90 drop-shadow-sm" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M32 54C32 38 30 24 22 12"/>
                    <path d="M28 42l-10-4M30 34l-12-4M29 26l-11-4M26 19l-8-3"/>
                    <path d="M31 40l11-4M31 32l12-4M29 24l10-4M25 17l7-2"/>
                </svg>
                @break

            @default
                {{-- Aroid / General botanical twin-leaf --}}
                <svg class="h-20 w-20 opacity-90 drop-shadow-sm" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M32 54V22"/>
                    <path d="M32 28C22 28 15 21 15 12c9 0 17 6 17 16Z" fill="currentColor" fill-opacity="0.16"/>
                    <path d="M32 34c10 0 18-7 18-17-10 0-18 7-18 17Z" fill="currentColor" fill-opacity="0.24"/>
                    <path d="M32 42c-8 0-14-5-14-12 7 0 14 5 14 12Z"/>
                    <path d="M22 54h20"/>
                </svg>
        @endswitch

        <span class="mt-2 rounded-full bg-white/15 backdrop-blur px-2.5 py-0.5 text-[10px] font-semibold tracking-wider uppercase">
            {{ $plant->category }}
        </span>
    </div>
@endif
