@php
    $serviceIcon = match ($icon) {
        'washer' => 'arrow-path-rounded-square',
        'fold' => 'archive-box',
        'shirt' => 'shirt',
        'baby' => 'shirt',
        'iron' => 'iron',
        'dryer' => 'sun',
        'hanger' => 'hanger',
        'express' => 'bolt',
        'treatment' => 'beaker',
        default => 'document-text',
    };
    $serviceIconVariant = 'outline';
@endphp

<x-icons.ui :name="$serviceIcon" :variant="$serviceIconVariant" />
