<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') — Berita UKM Peduli Kemanusiaan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans" data-portal-anim="{{ $portalAnimation }}" @if(config('app.debug')) data-portal-anim-preview="1" @endif>
    <div class="bg-nav text-neutral-300">
        <div class="site-container flex h-9 items-center justify-between text-[11px] font-medium uppercase tracking-wide">
            <span class="hidden normal-case text-ukm-krem sm:inline">UKM Peduli Kemanusiaan · UNESA</span>
            <span class="normal-case text-ukm-krem sm:hidden">UKMPK</span>
            <div class="flex items-center gap-4">
                @auth
                    <span class="normal-case text-neutral-300">{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
                    @if(auth()->user()->isAdmin() || auth()->user()->isEditor())
                        <a href="{{ route('admin.dashboard') }}" class="font-bold text-ukm-langit hover:text-white">Dashboard</a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-neutral-400 hover:text-white">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="font-bold text-white hover:text-ukm-langit">Masuk Admin / Editor</a>
                @endauth
            </div>
        </div>
    </div>

    <header class="site-header sticky top-0 z-50 border-b border-neutral-200 bg-white shadow-sm transition-shadow duration-300">
        <div class="site-container flex items-center justify-between gap-3 py-2">
            <a href="{{ route('articles.index') }}" class="group flex min-w-0 items-center gap-2.5 sm:gap-3">
                <x-ukmpk-logo size="header" class="transition group-hover:opacity-90" fetchpriority="high" />
                <div class="min-w-0 border-l border-neutral-200 pl-2.5 sm:pl-3">
                    <p class="text-lg font-extrabold leading-tight tracking-tight text-brand-600 md:text-xl">Berita UKMPK</p>
                    <p class="text-[13px] font-bold leading-snug text-ukm-coklat md:text-sm">Portal Informasi Kemanusiaan</p>
                </div>
            </a>
            <p class="hidden shrink-0 text-xs text-ink-500 lg:block">{{ now()->translatedFormat('l, d F Y') }}</p>
        </div>

        <nav class="border-t border-brand-100 bg-brand-50" aria-label="Kategori">
            <div class="site-container flex items-center gap-0 overflow-x-auto scrollbar-hide">
                <a href="{{ route('articles.index') }}"
                   class="nav-category {{ request()->routeIs('articles.index') ? 'nav-category-active' : '' }}">
                    Utama
                </a>
                @foreach($categories as $category)
                    <a href="{{ route('articles.category', $category->slug) }}"
                       class="nav-category {{ request()->routeIs('articles.category') && request()->route('slug') == $category->slug ? 'nav-category-active' : '' }}">
                        {{ $category->name }}
                    </a>
                @endforeach
            </div>
        </nav>
        <div class="header-rainbow" aria-hidden="true"></div>
    </header>

    @if($errors->any() || session('success') || session('error'))
        <div class="site-container py-3">
            @if($errors->any())
                <div class="border-l-4 border-ukm-merah bg-brand-50 px-4 py-2 text-sm text-ink-900">
                    @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                </div>
            @endif
            @if(session('success'))
                <div class="border-l-4 border-ukm-hijau bg-brand-50 px-4 py-2 text-sm text-ink-900">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="border-l-4 border-ukm-merah bg-brand-50 px-4 py-2 text-sm text-ink-900">{{ session('error') }}</div>
            @endif
        </div>
    @endif

    <main class="site-container py-6 md:py-8">
        @yield('content')
    </main>

    <footer class="mt-12 border-t-4 border-brand-600 bg-nav text-neutral-300">
        <div class="site-container py-10">
            <div class="flex flex-col gap-8 md:flex-row md:justify-between">
                <div class="flex max-w-sm flex-col gap-3 sm:flex-row sm:items-start sm:gap-4">
                    <x-ukmpk-logo size="sm" class="opacity-95" />
                    <div>
                        <p class="text-sm font-extrabold uppercase text-white">Berita UKMPK</p>
                        <p class="mt-2 text-sm leading-relaxed text-neutral-400">Media berita UKM Peduli Kemanusiaan Universitas Negeri Surabaya.</p>
                    </div>
                </div>
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest text-white">Telusuri</p>
                    <ul class="mt-3 grid grid-cols-2 gap-x-6 gap-y-2 text-sm sm:grid-cols-3">
                        @foreach($categories as $category)
                            <li>
                                <a href="{{ route('articles.category', $category->slug) }}" class="hover:text-ukm-langit">{{ $category->name }}</a>
                            </li>
                        @endforeach
                    </ul>
                </div>
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest text-white">Redaksi</p>
                    <p class="mt-3 text-sm">info@ukmpk-berita.test</p>
                    @guest
                        <a href="{{ route('login') }}" class="mt-2 inline-block text-sm font-bold text-ukm-langit hover:text-white">Masuk Admin / Editor</a>
                    @endguest
                </div>
            </div>
            <div class="header-rainbow mt-10 opacity-80" aria-hidden="true"></div>
            <p class="mt-6 text-center text-xs text-neutral-500">
                &copy; {{ date('Y') }} UKM Peduli Kemanusiaan UNESA. Semua hak dilindungi.
            </p>
        </div>
    </footer>
</body>
</html>
