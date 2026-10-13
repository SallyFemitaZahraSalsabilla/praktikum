@props(['type' => 'info'])

@php
    $warna = match ($type) {
        'bahaya' => '#f8d7da',
        'sukses' => '#d1e7dd',
        default => '#cfe2ff',
    };

    $teks = match ($type) {
        'bahaya' => '#842029',
        'sukses' => '#0f5132',
        default => '#084298',
    };
@endphp

<div style="padding: 12px; margin-bottom: 15px; background: {{ $warna }}; color: {{ $teks }}; border-radius: 5px;">
    {{ $slot }}
</div>
