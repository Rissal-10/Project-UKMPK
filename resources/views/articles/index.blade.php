@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<div class="space-y-12">
    <!-- Featured Articles -->
    @if($featured->count() > 0)
    <section>
        <h2 class="text-3xl font-bold mb-6">📌 Berita Unggulan</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($featured as $article)
            <article class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition">
                @if($article->thumbnail)
                    <img src="{{ asset('storage/' . $article->thumbnail) }}" alt="{{ $article->title }}"
                         class="w-full h-48 object-cover">
                @else
                    <div class="w-full h-48 bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center">
                        <span class="text-white text-4xl">📰</span>
                    </div>
                @endif
                <div class="p-6">
                    <a href="{{ route('articles.category', $article->category->slug) }}"
                       class="inline-block px-3 py-1 bg-blue-100 text-blue-600 text-sm rounded-full mb-3">
                        {{ $article->category->name }}
                    </a>
                    <h3 class="text-xl font-bold mb-2">
                        <a href="{{ route('articles.show', $article->slug) }}" class="hover:text-blue-600">
                            {{ $article->title }}
                        </a>
                    </h3>
                    <p class="text-gray-600 text-sm mb-4">
                        {{ Str::limit(strip_tags($article->content), 100) }}
                    </p>
                    <div class="flex justify-between items-center text-xs text-gray-500">
                        <span>{{ $article->user->name }}</span>
                        <span>{{ $article->created_at->format('d M Y') }}</span>
                    </div>
                </div>
            </article>
            @endforeach
        </div>
    </section>
    @endif

    <!-- Main Content with Sidebar -->
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <!-- Articles -->
        <div class="lg:col-span-3">
            <h2 class="text-3xl font-bold mb-6">🔥 Berita Terbaru</h2>
            <div class="space-y-6">
                @forelse($articles as $article)
                <article class="bg-white rounded-lg shadow hover:shadow-lg transition overflow-hidden">
                    <div class="flex flex-col md:flex-row">
                        @if($article->thumbnail)
                            <img src="{{ asset('storage/' . $article->thumbnail) }}" alt="{{ $article->title }}"
                                 class="w-full md:w-40 h-40 object-cover">
                        @else
                            <div class="w-full md:w-40 h-40 bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center">
                                <span class="text-white text-3xl">📰</span>
                            </div>
                        @endif
                        <div class="p-6 flex-1">
                            <a href="{{ route('articles.category', $article->category->slug) }}"
                               class="inline-block px-3 py-1 bg-blue-100 text-blue-600 text-xs rounded-full mb-2">
                                {{ $article->category->name }}
                            </a>
                            <h3 class="text-2xl font-bold mb-2">
                                <a href="{{ route('articles.show', $article->slug) }}" class="hover:text-blue-600">
                                    {{ $article->title }}
                                </a>
                            </h3>
                            <p class="text-gray-600 mb-4">
                                {{ Str::limit(strip_tags($article->content), 150) }}
                            </p>
                            <div class="flex justify-between items-center text-sm text-gray-500">
                                <span>{{ $article->user->name }}</span>
                                <span>{{ $article->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    </div>
                </article>
                @empty
                <p class="text-gray-500 text-center py-12">Tidak ada artikel yang dipublikasikan.</p>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="mt-8">
                {{ $articles->links() }}
            </div>
        </div>

        <!-- Sidebar -->
        <aside class="lg:col-span-1">
            <!-- Categories Widget -->
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <h3 class="text-lg font-bold mb-4">📂 Kategori</h3>
                <ul class="space-y-2">
                    @foreach($categories as $category)
                    <li>
                        <a href="{{ route('articles.category', $category->slug) }}"
                           class="text-blue-600 hover:text-blue-800 text-sm">
                            {{ $category->name }}
                            <span class="text-gray-500">({{ $category->articles_count ?? 0 }})</span>
                        </a>
                    </li>
                    @endforeach
                </ul>
            </div>

            <!-- Popular Articles Widget -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-bold mb-4">⭐ Populer</h3>
                <ul class="space-y-3">
                    @foreach($articles->take(5) as $item)
                    <li>
                        <a href="{{ route('articles.show', $item->slug) }}"
                           class="text-sm text-gray-700 hover:text-blue-600 line-clamp-2">
                            {{ $item->title }}
                        </a>
                        <p class="text-xs text-gray-500 mt-1">{{ $item->created_at->format('d M Y') }}</p>
                    </li>
                    @endforeach
                </ul>
            </div>
        </aside>
    </div>
</div>
@endsection
