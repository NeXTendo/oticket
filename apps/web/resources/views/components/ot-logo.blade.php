@props([
    'showWordmark' => true,
    'size' => 'md', // sm, md, lg
    'color' => 'text-[#1F1F1D]',
    'textColor' => 'text-[#1F1F1D]',
])

@php
    $symbolDimensions = match($size) {
        'sm' => 'w-6 h-6',
        'lg' => 'w-10 h-10',
        'xl' => 'w-12 h-12',
        default => 'w-8 h-8',
    };

    $textClasses = match($size) {
        'sm' => 'text-base',
        'lg' => 'text-2xl',
        'xl' => 'text-3xl',
        default => 'text-lg',
    };
@endphp

<div {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5 shrink-0 select-none']) }}>
    {{-- Official OT Orbital Symbol --}}
    <svg class="{{ $symbolDimensions }} {{ $color }} shrink-0" viewBox="0 0 44 40" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="OTicket Symbol">
        {{-- Letter 'O' --}}
        <rect x="6" y="11" width="13" height="18" rx="6.5" stroke="currentColor" stroke-width="3.2" stroke-linecap="round"/>
        {{-- Letter 'T' --}}
        <line x1="21.5" y1="11" x2="35.5" y2="11" stroke="currentColor" stroke-width="3.2" stroke-linecap="round"/>
        <line x1="28.5" y1="11" x2="28.5" y2="29" stroke="currentColor" stroke-width="3.2" stroke-linecap="round"/>
        {{-- Continuous Orbital Swoop from bottom-left around to top-right --}}
        <path d="M 3.5 25 C 2.5 34.5, 15.5 38.5, 28.5 34.5 C 38.5 31, 42.5 17, 38.5 7.5"
              stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
        {{-- Arrowhead at top-right pointing up-right --}}
        <path d="M 32 8 L 39 7 L 39.5 14"
              stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>

    @if($showWordmark)
        <span class="font-extrabold tracking-tight {{ $textClasses }} {{ $textColor }}">OTicket</span>
    @endif
</div>
