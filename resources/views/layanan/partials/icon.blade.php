@php
    $serviceIcon = match ($icon) {
        'washer' => 'arrow-path-rounded-square',
        'fold' => 'archive-box',
        'shirt' => 'shirt',
        'baby' => 'heart',
        'iron' => 'iron',
        'dryer' => 'sun',
        'hanger' => 'hanger',
        'express' => 'bolt',
        'treatment' => 'sparkles',
        default => 'sparkles',
    };
    $serviceIconVariant = in_array($serviceIcon, ['iron', 'hanger'], true) ? 'outline' : 'solid';
@endphp

<x-icons.ui :name="$serviceIcon" :variant="$serviceIconVariant" />
