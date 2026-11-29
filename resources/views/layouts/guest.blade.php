<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') — Berita UKMPK</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-brand-50 font-sans antialiased" data-portal-anim="{{ $portalAnimation ?? 'subtle' }}">
    <div class="bg-nav px-4 py-2 text-center text-[11px] font-bold uppercase tracking-wide text-white">
        <span class="text-ukm-langit">BERITA</span> UKMPK · Panel Redaksi
    </div>
    <div class="header-rainbow" aria-hidden="true"></div>
    <div class="flex min-h-[calc(100vh-44px)] flex-col items-center justify-center px-4 py-12">
        @yield('content')
        <p class="mt-8 text-center text-sm text-ink-500">
            <a href="{{ route('articles.index') }}" class="font-bold text-brand-600 hover:text-brand-500">&larr; Kembali ke beranda</a>
        </p>
    </div>
</body>
</html>
