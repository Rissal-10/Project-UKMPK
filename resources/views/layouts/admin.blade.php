<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Admin UKMPK</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-slate-100 font-sans antialiased">
    <div class="flex">
        <!-- Sidebar -->
        <nav class="w-64 bg-nav text-white min-h-screen">
            <div class="border-b border-gray-700 p-6">
                <a href="{{ route('articles.index') }}" class="block">
                    <x-ukmpk-logo size="sm" class="mx-auto opacity-95" />
                </a>
                <p class="mt-3 text-center text-xs font-bold uppercase tracking-widest text-white">Panel Admin</p>
                <a href="{{ route('articles.index') }}" class="mt-2 block text-center text-xs text-gray-400 hover:text-white">&larr; Lihat situs</a>
            </div>
            <ul class="space-y-2 px-4">
                <li>
                    <a href="{{ route('admin.dashboard') }}"
                       class="block px-4 py-2 rounded hover:bg-gray-700 {{ request()->routeIs('admin.dashboard') ? 'bg-gray-700' : '' }}">
                        Dashboard
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.articles.index') }}"
                       class="block px-4 py-2 rounded hover:bg-gray-700 {{ request()->routeIs('admin.articles.*') ? 'bg-gray-700' : '' }}">
                        Artikel
                    </a>
                </li>
                @if(auth()->user()->isAdmin())
                    <li>
                        <a href="{{ route('admin.categories.index') }}"
                           class="block px-4 py-2 rounded hover:bg-gray-700 {{ request()->routeIs('admin.categories.*') ? 'bg-gray-700' : '' }}">
                            Kategori
                        </a>
                    </li>
                @endif
                <li>
                    <a href="{{ route('admin.comments.index') }}"
                       class="block px-4 py-2 rounded hover:bg-gray-700 {{ request()->routeIs('admin.comments.*') ? 'bg-gray-700' : '' }}">
                        Komentar
                    </a>
                </li>
                <li class="border-t border-gray-700 pt-4 mt-4">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full text-left px-4 py-2 rounded hover:bg-gray-700 text-red-400">
                            Logout
                        </button>
                    </form>
                </li>
            </ul>
        </nav>

        <!-- Main Content -->
        <div class="flex-1">
            <!-- Top Bar -->
            <div class="bg-white shadow">
                <div class="container mx-auto px-6 py-4 flex justify-between items-center">
                    <h2 class="text-2xl font-bold text-gray-800">@yield('title')</h2>
                    <div class="text-sm text-gray-600">
                        {{ auth()->user()->name }} ({{ ucfirst(auth()->user()->role) }})
                    </div>
                </div>
            </div>

            <!-- Flash Messages -->
            <div class="container mx-auto px-6 py-4">
                @if($errors->any())
                    <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                        @foreach($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                @if(session('success'))
                    <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                        {{ session('error') }}
                    </div>
                @endif
            </div>

            <!-- Page Content -->
            <div class="container mx-auto px-6 pb-8">
                @yield('content')
            </div>
        </div>
    </div>
    @stack('scripts')
    <x-delete-confirm-modal />
    @stack('modals')
</body>
</html>
