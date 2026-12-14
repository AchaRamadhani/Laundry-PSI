@props([
    'name',
    'variant' => 'outline',
])

@php
    // Keep one visual family throughout the site. Solid/outline differences had
    // been amplified by page-level CSS and made the same icon look inconsistent.
    $variant = 'outline';

    // Blade expands the special $attributes bag when it is forwarded to a
    // nested Flux component. A differently named bag becomes a literal
    // `iconAttributes` HTML attribute, dropping classes and hidden state.
    $attributes = $attributes->class([
        'ui-icon',
        $variant === 'solid' ? 'ui-icon-solid' : 'ui-icon-outline',
    ]);
@endphp

@switch($name)
    @case('home') <flux:icon.home :variant="$variant" {{ $attributes }} /> @break
    @case('clipboard-document-list') <flux:icon.clipboard-document-list :variant="$variant" {{ $attributes }} /> @break
    @case('clipboard-document-check') <flux:icon.clipboard-document-check :variant="$variant" {{ $attributes }} /> @break
    @case('shopping-cart') <flux:icon.shopping-cart :variant="$variant" {{ $attributes }} /> @break
    @case('check-circle') <flux:icon.check-circle :variant="$variant" {{ $attributes }} /> @break
    @case('check') <flux:icon.check :variant="$variant" {{ $attributes }} /> @break
    @case('bars-3') <flux:icon.bars-3 :variant="$variant" {{ $attributes }} /> @break
    @case('users') <flux:icon.users :variant="$variant" {{ $attributes }} /> @break
    @case('user') <flux:icon.user :variant="$variant" {{ $attributes }} /> @break
    @case('user-circle') <flux:icon.user-circle :variant="$variant" {{ $attributes }} /> @break
    @case('user-plus') <flux:icon.user-plus :variant="$variant" {{ $attributes }} /> @break
    @case('cube') <flux:icon.cube :variant="$variant" {{ $attributes }} /> @break
    @case('scale') <flux:icon.scale :variant="$variant" {{ $attributes }} /> @break
    @case('heart') <flux:icon.heart :variant="$variant" {{ $attributes }} /> @break
    @case('chart-pie') <flux:icon.chart-pie :variant="$variant" {{ $attributes }} /> @break
    @case('cog-6-tooth') <flux:icon.cog-6-tooth :variant="$variant" {{ $attributes }} /> @break
    @case('archive-box') <flux:icon.archive-box :variant="$variant" {{ $attributes }} /> @break
    @case('clock') <flux:icon.clock :variant="$variant" {{ $attributes }} /> @break
    @case('shopping-bag') <flux:icon.shopping-bag :variant="$variant" {{ $attributes }} /> @break
    @case('calendar-days')
        @if ($variant === 'solid')
            <flux:icon.calendar-days :variant="$variant" {{ $attributes }} />
        @else
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $attributes }}>
                <rect x="3.5" y="5.5" width="17" height="15" rx="2" />
                <path d="M7.5 3.5v4M16.5 3.5v4M4 10h16" />
            </svg>
        @endif
        @break
    @case('wallet') <flux:icon.wallet :variant="$variant" {{ $attributes }} /> @break
    @case('sun') <flux:icon.sun :variant="$variant" {{ $attributes }} /> @break
    @case('arrow-path-rounded-square') <flux:icon.arrow-path-rounded-square :variant="$variant" {{ $attributes }} /> @break
    @case('arrow-path') <flux:icon.arrow-path :variant="$variant" {{ $attributes }} /> @break
    @case('star') <flux:icon.star :variant="$variant" {{ $attributes }} /> @break
    @case('chart-bar') <flux:icon.chart-bar :variant="$variant" {{ $attributes }} /> @break
    @case('bell-alert') <flux:icon.bell-alert :variant="$variant" {{ $attributes }} /> @break
    @case('magnifying-glass') <flux:icon.magnifying-glass :variant="$variant" {{ $attributes }} /> @break
    @case('information-circle') <flux:icon.information-circle :variant="$variant" {{ $attributes }} /> @break
    @case('map-pin') <flux:icon.map-pin :variant="$variant" {{ $attributes }} /> @break
    @case('pause-circle') <flux:icon.pause-circle :variant="$variant" {{ $attributes }} /> @break
    @case('funnel') <flux:icon.funnel :variant="$variant" {{ $attributes }} /> @break
    @case('pencil') <flux:icon.pencil :variant="$variant" {{ $attributes }} /> @break
    @case('trash') <flux:icon.trash :variant="$variant" {{ $attributes }} /> @break
    @case('eye') <flux:icon.eye :variant="$variant" {{ $attributes }} /> @break
    @case('eye-slash') <flux:icon.eye-slash :variant="$variant" {{ $attributes }} /> @break
    @case('plus') <flux:icon.plus :variant="$variant" {{ $attributes }} /> @break
    @case('minus') <flux:icon.minus :variant="$variant" {{ $attributes }} /> @break
    @case('x-mark') <flux:icon.x-mark :variant="$variant" {{ $attributes }} /> @break
    @case('x-circle') <flux:icon.x-circle :variant="$variant" {{ $attributes }} /> @break
    @case('arrow-left') <flux:icon.arrow-left :variant="$variant" {{ $attributes }} /> @break
    @case('arrow-right') <flux:icon.arrow-right :variant="$variant" {{ $attributes }} /> @break
    @case('arrow-right-end-on-rectangle') <flux:icon.arrow-right-end-on-rectangle :variant="$variant" {{ $attributes }} /> @break
    @case('chevron-down') <flux:icon.chevron-down :variant="$variant" {{ $attributes }} /> @break
    @case('document-text') <flux:icon.document-text :variant="$variant" {{ $attributes }} /> @break
    @case('lock-closed') <flux:icon.lock-closed :variant="$variant" {{ $attributes }} /> @break
    @case('envelope') <flux:icon.envelope :variant="$variant" {{ $attributes }} /> @break
    @case('paper-airplane') <flux:icon.paper-airplane :variant="$variant" {{ $attributes }} /> @break
    @case('shield-check') <flux:icon.shield-check :variant="$variant" {{ $attributes }} /> @break
    @case('scissors') <flux:icon.scissors :variant="$variant" {{ $attributes }} /> @break
    @case('banknotes') <flux:icon.banknotes :variant="$variant" {{ $attributes }} /> @break
    @case('beaker') <flux:icon.beaker :variant="$variant" {{ $attributes }} /> @break
    @case('bolt') <flux:icon.bolt :variant="$variant" {{ $attributes }} /> @break
    @case('shirt')
        <svg viewBox="0 0 24 24" aria-hidden="true" {{ $attributes }}>
            <path d="M8.1 3.2 4.5 5 2 9.1l3.3 2 1.5-2.2V21h12.4V8.9l1.5 2.2 3.3-2L21.5 5l-3.6-1.8h-2a3.9 3.9 0 0 1-7.8 0Z" />
        </svg>
        @break
    @case('hanger')
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $attributes }}>
            <path d="M12 7.5a2.25 2.25 0 1 1 2.25 2.25c-.83 0-1.5.67-1.5 1.5v.5" />
            <path d="m3 17.25 7.8-5.2a2.2 2.2 0 0 1 2.4 0l7.8 5.2a1.9 1.9 0 0 1-1.05 3.5H4.05A1.9 1.9 0 0 1 3 17.25Z" />
        </svg>
        @break
    @case('iron')
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $attributes }}>
            <path d="M3 16h17a2 2 0 0 0 2-2v-1a3 3 0 0 0-3-3h-3l-2-4H9v5l-4 2a4 4 0 0 0-2 3Z" />
            <path d="M3 19h18" />
        </svg>
        @break
    @default <flux:icon.document-text :variant="$variant" {{ $attributes }} />
@endswitch
