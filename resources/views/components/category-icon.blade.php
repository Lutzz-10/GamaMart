@props(['category'])

@php
    $key = \Illuminate\Support\Str::lower(trim(($category->slug ?? '') . ' ' . ($category->name ?? '')));

    $icon = match (true) {
        \Illuminate\Support\Str::contains($key, ['elektronik', 'gadget', 'komputer', 'laptop', 'handphone', 'audio']) => 'electronics',
        \Illuminate\Support\Str::contains($key, ['fashion', 'pakaian', 'baju', 'busana', 'tas', 'sepatu', 'aksesoris']) => 'fashion',
        \Illuminate\Support\Str::contains($key, ['rumah-tangga', 'rumah tangga', 'rumah', 'dapur', 'perabot', 'furniture']) => 'home',
        \Illuminate\Support\Str::contains($key, ['alat-tulis', 'alat tulis', 'kantor', 'stationery', 'atk', 'buku', 'belajar']) => 'stationery',
        \Illuminate\Support\Str::contains($key, ['makanan', 'minuman', 'kuliner', 'kopi', 'snack', 'food']) => 'food',
        \Illuminate\Support\Str::contains($key, ['olahraga', 'sport', 'fitness', 'gym']) => 'sport',
        \Illuminate\Support\Str::contains($key, ['kesehatan', 'kecantikan', 'skincare', 'kosmetik', 'obat']) => 'health',
        \Illuminate\Support\Str::contains($key, ['otomotif', 'motor', 'mobil', 'kendaraan']) => 'automotive',
        \Illuminate\Support\Str::contains($key, ['hobi', 'mainan', 'game', 'gaming']) => 'hobby',
        default => 'default',
    };
@endphp

@switch($icon)
    @case('electronics')
        <svg {{ $attributes->merge(['class' => 'w-6 h-6']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect x="3" y="4" width="18" height="12" rx="2" fill="currentColor" fill-opacity="0.14"/>
            <path d="M8 20h8"/>
            <path d="M12 16v4"/>
        </svg>
        @break

    @case('fashion')
        <svg {{ $attributes->merge(['class' => 'w-6 h-6']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M8.5 4.5 6 6.5 3 8l2 4 2.5-1V19.5a1 1 0 0 0 1 1h7a1 1 0 0 0 1-1V11l2.5 1 2-4-3-1.5-2.5-2a3.5 2.5 0 0 1-7 0Z" fill="currentColor" fill-opacity="0.14"/>
        </svg>
        @break

    @case('home')
        <svg {{ $attributes->merge(['class' => 'w-6 h-6']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M5 8.85 12 3l7 5.85V19.5a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V8.85Z" fill="currentColor" fill-opacity="0.14" stroke="none"/>
            <path d="M3 10.5 12 3l9 7.5"/>
            <path d="M5 8.85V19.5a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V8.85"/>
            <path d="M9.5 20.5V15a1 1 0 0 1 1-1h3a1 1 0 0 1 1 1v5.5"/>
        </svg>
        @break

    @case('stationery')
        <svg {{ $attributes->merge(['class' => 'w-6 h-6']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect x="4" y="4" width="11" height="16" rx="2" fill="currentColor" fill-opacity="0.14"/>
            <path d="M7 9h5"/>
            <path d="M7 12.5h5"/>
            <path d="M7 16h3"/>
            <path d="M18 5.5a1.25 1.25 0 0 1 2.5 0V16l-1.25 3.5L18 16V5.5Z"/>
            <path d="M18 8.5h2.5"/>
        </svg>
        @break

    @case('food')
        <svg {{ $attributes->merge(['class' => 'w-6 h-6']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M5 9h11v5.5a5 5 0 0 1-5 5h-1a5 5 0 0 1-5-5V9Z" fill="currentColor" fill-opacity="0.14"/>
            <path d="M16 10.5h1.5a2.5 2.5 0 0 1 0 5H16"/>
            <path d="M8.5 4.5v2"/>
            <path d="M12.5 4.5v2"/>
            <path d="M4 20h13"/>
        </svg>
        @break

    @case('sport')
        <svg {{ $attributes->merge(['class' => 'w-6 h-6']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect x="5" y="7" width="3" height="10" rx="1" fill="currentColor" fill-opacity="0.14"/>
            <rect x="16" y="7" width="3" height="10" rx="1" fill="currentColor" fill-opacity="0.14"/>
            <rect x="2.5" y="9" width="2.5" height="6" rx="0.8"/>
            <rect x="19" y="9" width="2.5" height="6" rx="0.8"/>
            <path d="M8 12h8"/>
        </svg>
        @break

    @case('health')
        <svg {{ $attributes->merge(['class' => 'w-6 h-6']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M12 20s-7-4.35-7-9.5A4.25 4.25 0 0 1 12 7.4a4.25 4.25 0 0 1 7 3.1C19 15.65 12 20 12 20Z" fill="currentColor" fill-opacity="0.14"/>
            <path d="M12 9.5v4"/>
            <path d="M10 11.5h4"/>
        </svg>
        @break

    @case('automotive')
        <svg {{ $attributes->merge(['class' => 'w-6 h-6']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M5 11l1.5-4.5A1.5 1.5 0 0 1 8 5.5h8a1.5 1.5 0 0 1 1.5 1L19 11"/>
            <path d="M4 11h16a1 1 0 0 1 1 1v4.5a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V12a1 1 0 0 1 1-1Z" fill="currentColor" fill-opacity="0.14"/>
            <path d="M5.5 17.5V19.5"/>
            <path d="M18.5 17.5V19.5"/>
            <circle cx="7" cy="14.25" r="1"/>
            <circle cx="17" cy="14.25" r="1"/>
        </svg>
        @break

    @case('hobby')
        <svg {{ $attributes->merge(['class' => 'w-6 h-6']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect x="3" y="7" width="18" height="10" rx="4" fill="currentColor" fill-opacity="0.14"/>
            <path d="M8 10v4"/>
            <path d="M6 12h4"/>
            <circle cx="15.5" cy="11" r="0.9" fill="currentColor" stroke="none"/>
            <circle cx="17.5" cy="13" r="0.9" fill="currentColor" stroke="none"/>
        </svg>
        @break

    @default
        <svg {{ $attributes->merge(['class' => 'w-6 h-6']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect x="4" y="4" width="7" height="7" rx="1.5" fill="currentColor" fill-opacity="0.22"/>
            <rect x="13" y="4" width="7" height="7" rx="1.5"/>
            <rect x="4" y="13" width="7" height="7" rx="1.5"/>
            <rect x="13" y="13" width="7" height="7" rx="1.5"/>
        </svg>
@endswitch
