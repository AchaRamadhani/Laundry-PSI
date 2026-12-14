@props(['status' => 'Buka'])

@php
    $normalizedStatus = mb_strtolower(trim($status));
    $icon = match ($normalizedStatus) {
        'buka' => 'check-circle',
        'istirahat' => 'pause-circle',
        default => 'x-circle',
    };
@endphp

<x-icons.ui :name="$icon" {{ $attributes->class('context-icon') }} />
