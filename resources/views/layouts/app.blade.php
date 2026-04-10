<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Portal Berita</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow">
        <div class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center gap-8">
                    <a href="/" class="text-2xl font-bold text-blue-600">📰 Berita News</a>
                    <div class="hidden md:flex gap-6">
                        <a href="/" class="text-gray-700 hover:text-blue-600">Beranda</a>
                        <div class="relative group">
                            <button class="text-gray-700 hover:text-blue-600">Kategori</button>
                            <div class="hidden group-hover:block absolute left-0 w-40 bg-white shadow rounded mt-0">
                                @foreach($categories as $category)
                                    <a href="{{ route('articles.category', $category->slug) }}"
                                       class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                                        {{ $category->name }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                <div class="flex gap-4 items-center">
                    @auth
                        <span class="text-sm text-gray-600">{{ auth()->user()->name }}</span>
                        @if(auth()->user()->isAdmin() || auth()->user()->isEditor())
                            <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                                Admin
                            </a>
                        @endif
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="px-4 py-2 text-red-600 hover:text-red-800">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                            Login
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
            {{ session('error') }}
        </div>
    @endif

    <!-- Main Content -->
    <main class="container mx-auto px-4 py-8">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white mt-12 py-8">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
                <div>
                    <h3 class="text-lg font-bold mb-4">📰 Berita News</h3>
                    <p class="text-gray-400">Portal berita terpercaya dengan konten berkualitas tinggi untuk seluruh Indonesia.</p>
                </div>
                <div>
                    <h4 class="font-bold mb-4">Kategori</h4>
                    <ul class="text-gray-400 space-y-2">
                        @foreach($categories->take(5) as $category)
                            <li><a href="{{ route('articles.category', $category->slug) }}" class="hover:text-white">{{ $category->name }}</a></li>
                        @endforeach
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold mb-4">Kontak</h4>
                    <p class="text-gray-400">Email: info@beritanews.com</p>
                    <p class="text-gray-400">Phone: +62 21 1234 5678</p>
                </div>
            </div>
            <div class="border-t border-gray-700 pt-8 text-center text-gray-400">
                <p>&copy; 2024 Berita News. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>
