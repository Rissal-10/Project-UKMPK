<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Gaya animasi portal (halaman publik)
    |--------------------------------------------------------------------------
    | off        — tanpa animasi tambahan
    | subtle     — hover halus, header saat scroll (default)
    | motion     — + muncul saat scroll, garis pelangi bergerak pelan
    | expressive — + stagger lebih kuat, hero sedikit zoom
    */
    'animation' => env('PORTAL_ANIMATION', 'subtle'),

    'animation_options' => [
        'off' => 'Mati — performa maksimal, tanpa efek',
        'subtle' => 'Halus — hover kartu & bayangan header (disarankan)',
        'motion' => 'Gerak — konten fade-in saat discroll',
        'expressive' => 'Ekspresif — transisi lebih terasa (beranda)',
    ],
];
