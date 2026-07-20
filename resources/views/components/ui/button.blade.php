@props([
    'variant' => 'primary',
    'type' => 'button',
])

@php
    // Base Classes
    $baseClasses = "inline-flex items-center justify-center font-medium transition-all duration-200 ease-in-out cursor-pointer rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-offset-1";

    // Animasi Hover
    $animationClasses = "hover:scale-[1.02] active:scale-[0.98]";

    // Varian Warna
    $variants = [
        'primary'   => 'bg-blue-600 hover:bg-blue-700 text-white focus:ring-blue-500 shadow-sm',
        'secondary' => 'bg-slate-200 hover:bg-slate-300 text-slate-800 focus:ring-slate-300',
        'danger'    => 'bg-red-600 hover:bg-red-700 text-white focus:ring-red-500 shadow-sm',
        'ghost'     => 'bg-transparent hover:bg-slate-100 text-slate-600 hover:text-slate-900',
        'print'     => 'bg-slate-800 hover:bg-slate-900 text-white focus:ring-slate-800 shadow-sm', // Varian baru untuk cetak
    ];

    $selectedVariant = $variants[$variant] ?? $variants['primary'];
@endphp

<button type="{{ $type }}" {{ $attributes->merge(['class' => "$baseClasses $animationClasses $selectedVariant"]) }}>
    {{ $slot }}
</button>
