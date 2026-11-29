@props(['size' => 'md'])

@php
    $sizes = [
        'header' => 'h-11 w-auto shrink-0 object-contain object-left sm:h-[52px] md:h-16 lg:h-[4.5rem]',
        'sm' => 'h-auto max-h-10 w-auto max-w-[min(100%,11rem)] object-contain object-left',
        'md' => 'h-auto max-h-14 w-auto max-w-[min(100%,13rem)] object-contain object-left sm:max-h-16 sm:max-w-[14rem]',
        'lg' => 'h-auto max-h-20 w-auto max-w-[min(100%,16rem)] object-contain object-left sm:max-h-24 sm:max-w-[18rem]',
    ];
    $class = $sizes[$size] ?? $sizes['md'];
@endphp

<img src="{{ asset('images/logo-ukmpk.png') }}" alt="UKM Peduli Kemanusiaan UNESA"
     {{ $attributes->merge(['class' => $class]) }}
     decoding="async">
