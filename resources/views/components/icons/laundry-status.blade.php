@props(['status', 'variant' => 'solid'])

@php
    $iconName = match (strtolower($status)) {
        'antrean', 'antrian' => 'clock',
        'diproses', 'proses' => 'cog-6-tooth',
        'dicuci' => 'arrow-path-rounded-square',
        'dikeringkan', 'pengeringan' => 'sun',
        'disetrika' => 'iron',
        'selesai' => 'check-circle',
        'diambil' => 'shopping-bag',
        default => 'document-text',
    };
    $iconVariant = $iconName === 'iron' ? 'outline' : $variant;
@endphp

<x-icons.ui :name="$iconName" :variant="$iconVariant" {{ $attributes }} />
