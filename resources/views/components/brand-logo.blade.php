@props(['dark' => false, 'size' => 'md'])
@php
    $iconClass = match($size) {
        'sm' => 'w-7 h-7',
        'lg' => 'w-11 h-11',
        default => 'w-9 h-9',
    };
    $titleClass = $dark ? 'text-white' : 'text-[#071D40]';
    $subClass = $dark ? 'text-[#4fd1cf]' : 'text-[#009E9C]';
@endphp
<div {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5 select-none']) }}>
    <svg class="{{ $iconClass }} shrink-0" viewBox="0 0 64 48" fill="none" xmlns="http://www.w3.org/2000/svg">
        <defs>
            <linearGradient id="nrmGrad-{{ $dark ? 'd' : 'l' }}" x1="4" y1="42" x2="58" y2="8" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#009E9C"/>
                <stop offset="48%" stop-color="#00A6A0"/>
                <stop offset="72%" stop-color="#07539A"/>
                <stop offset="100%" stop-color="#071D40"/>
            </linearGradient>
        </defs>
        <path d="M8 40 C14 22, 22 6, 28 12 C33 17, 29 36, 36 38 C42 40, 49 23, 55 12"
              stroke="url(#nrmGrad-{{ $dark ? 'd' : 'l' }})" stroke-width="8" stroke-linecap="round" stroke-linejoin="round"/>
        <circle cx="55" cy="10" r="6" fill="{{ $dark ? '#071D40' : '#FFFFFF' }}" stroke="#07539A" stroke-width="2.5"/>
        <circle cx="55" cy="10" r="2.4" fill="#009E9C"/>
    </svg>
    <div class="leading-none">
        <div class="font-heading font-bold tracking-[0.14em] text-sm {{ $titleClass }}">NIRMANA</div>
        <div class="text-[9px] font-semibold tracking-[0.2em] uppercase mt-0.5 {{ $subClass }}">Creative Academy</div>
    </div>
</div>
