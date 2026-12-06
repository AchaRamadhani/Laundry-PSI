@props([
    'name',
    'variant' => 'outline',
])

@php
    $iconAttributes = $attributes->class([
        'ui-icon',
        $variant === 'solid' ? 'ui-icon-solid' : 'ui-icon-outline',
    ]);
@endphp

@switch($name)
    @case('home') <flux:icon.home :variant="$variant" {{ $iconAttributes }} /> @break
    @case('clipboard-document-list') <flux:icon.clipboard-document-list :variant="$variant" {{ $iconAttributes }} /> @break
    @case('shopping-cart') <flux:icon.shopping-cart :variant="$variant" {{ $iconAttributes }} /> @break
    @case('check-circle') <flux:icon.check-circle :variant="$variant" {{ $iconAttributes }} /> @break
    @case('bars-3') <flux:icon.bars-3 :variant="$variant" {{ $iconAttributes }} /> @break
    @case('users') <flux:icon.users :variant="$variant" {{ $iconAttributes }} /> @break
    @case('user') <flux:icon.user :variant="$variant" {{ $iconAttributes }} /> @break
    @case('user-circle') <flux:icon.user-circle :variant="$variant" {{ $iconAttributes }} /> @break
    @case('user-plus') <flux:icon.user-plus :variant="$variant" {{ $iconAttributes }} /> @break
    @case('cube') <flux:icon.cube :variant="$variant" {{ $iconAttributes }} /> @break
    @case('scale') <flux:icon.scale :variant="$variant" {{ $iconAttributes }} /> @break
    @case('heart') <flux:icon.heart :variant="$variant" {{ $iconAttributes }} /> @break
    @case('chart-pie') <flux:icon.chart-pie :variant="$variant" {{ $iconAttributes }} /> @break
    @case('cog-6-tooth') <flux:icon.cog-6-tooth :variant="$variant" {{ $iconAttributes }} /> @break
    @case('archive-box') <flux:icon.archive-box :variant="$variant" {{ $iconAttributes }} /> @break
    @case('clock') <flux:icon.clock :variant="$variant" {{ $iconAttributes }} /> @break
    @case('shopping-bag') <flux:icon.shopping-bag :variant="$variant" {{ $iconAttributes }} /> @break
    @case('calendar-days') <flux:icon.calendar-days :variant="$variant" {{ $iconAttributes }} /> @break
    @case('wallet') <flux:icon.wallet :variant="$variant" {{ $iconAttributes }} /> @break
    @case('sun') <flux:icon.sun :variant="$variant" {{ $iconAttributes }} /> @break
    @case('sparkles') <flux:icon.sparkles :variant="$variant" {{ $iconAttributes }} /> @break
    @case('arrow-path-rounded-square') <flux:icon.arrow-path-rounded-square :variant="$variant" {{ $iconAttributes }} /> @break
    @case('arrow-path') <flux:icon.arrow-path :variant="$variant" {{ $iconAttributes }} /> @break
    @case('star') <flux:icon.star :variant="$variant" {{ $iconAttributes }} /> @break
    @case('chart-bar') <flux:icon.chart-bar :variant="$variant" {{ $iconAttributes }} /> @break
    @case('bell-alert') <flux:icon.bell-alert :variant="$variant" {{ $iconAttributes }} /> @break
    @case('magnifying-glass') <flux:icon.magnifying-glass :variant="$variant" {{ $iconAttributes }} /> @break
    @case('information-circle') <flux:icon.information-circle :variant="$variant" {{ $iconAttributes }} /> @break
    @case('funnel') <flux:icon.funnel :variant="$variant" {{ $iconAttributes }} /> @break
    @case('pencil') <flux:icon.pencil :variant="$variant" {{ $iconAttributes }} /> @break
    @case('trash') <flux:icon.trash :variant="$variant" {{ $iconAttributes }} /> @break
    @case('eye') <flux:icon.eye :variant="$variant" {{ $iconAttributes }} /> @break
    @case('eye-slash') <flux:icon.eye-slash :variant="$variant" {{ $iconAttributes }} /> @break
    @case('plus') <flux:icon.plus :variant="$variant" {{ $iconAttributes }} /> @break
    @case('minus') <flux:icon.minus :variant="$variant" {{ $iconAttributes }} /> @break
    @case('x-mark') <flux:icon.x-mark :variant="$variant" {{ $iconAttributes }} /> @break
    @case('arrow-left') <flux:icon.arrow-left :variant="$variant" {{ $iconAttributes }} /> @break
    @case('arrow-right') <flux:icon.arrow-right :variant="$variant" {{ $iconAttributes }} /> @break
    @case('arrow-right-end-on-rectangle') <flux:icon.arrow-right-end-on-rectangle :variant="$variant" {{ $iconAttributes }} /> @break
    @case('chevron-down') <flux:icon.chevron-down :variant="$variant" {{ $iconAttributes }} /> @break
    @case('document-text') <flux:icon.document-text :variant="$variant" {{ $iconAttributes }} /> @break
    @case('lock-closed') <flux:icon.lock-closed :variant="$variant" {{ $iconAttributes }} /> @break
    @case('envelope') <flux:icon.envelope :variant="$variant" {{ $iconAttributes }} /> @break
    @case('paper-airplane') <flux:icon.paper-airplane :variant="$variant" {{ $iconAttributes }} /> @break
    @case('shield-check') <flux:icon.shield-check :variant="$variant" {{ $iconAttributes }} /> @break
    @case('scissors') <flux:icon.scissors :variant="$variant" {{ $iconAttributes }} /> @break
    @case('banknotes') <flux:icon.banknotes :variant="$variant" {{ $iconAttributes }} /> @break
    @case('beaker') <flux:icon.beaker :variant="$variant" {{ $iconAttributes }} /> @break
    @case('bolt') <flux:icon.bolt :variant="$variant" {{ $iconAttributes }} /> @break
    @case('shirt')
        <svg viewBox="0 0 24 24" aria-hidden="true" {{ $iconAttributes }}>
            <path d="M8.1 3.2 4.5 5 2 9.1l3.3 2 1.5-2.2V21h12.4V8.9l1.5 2.2 3.3-2L21.5 5l-3.6-1.8h-2a3.9 3.9 0 0 1-7.8 0Z" />
        </svg>
        @break
    @case('hanger')
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $iconAttributes }}>
            <path d="M12 7.5a2.25 2.25 0 1 1 2.25 2.25c-.83 0-1.5.67-1.5 1.5v.5" />
            <path d="m3 17.25 7.8-5.2a2.2 2.2 0 0 1 2.4 0l7.8 5.2a1.9 1.9 0 0 1-1.05 3.5H4.05A1.9 1.9 0 0 1 3 17.25Z" />
        </svg>
        @break
    @case('iron')
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $iconAttributes }}>
            <path d="M3 16h17a2 2 0 0 0 2-2v-1a3 3 0 0 0-3-3h-3l-2-4H9v5l-4 2a4 4 0 0 0-2 3Z" />
            <path d="M3 19h18" />
        </svg>
        @break
    @default <flux:icon.sparkles :variant="$variant" {{ $iconAttributes }} />
@endswitch
