@extends('layouts.app')

@section('title', 'Kategori: ' . $category->name)

@section('content')
<div>
    <!-- Category Header -->
    <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-lg p-8 mb-8">
        <h1 class="text-4xl font-bold mb-2">{{ $category->name }}</h1>
        <p class="text-blue-100">Menampilkan {{ $articles->total() }} artikel dalam kategori ini</p>
    </div>

    <!-- Articles Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        @forelse($articles as $article)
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
                   class="inline-block px-3 py-1 bg-blue-100 text-blue-600 text-xs rounded-full font-medium mb-3">
                    {{ $article->category->name }}
                </a>
                <h3 class="text-xl font-bold mb-2 line-clamp-2">
                    <a href="{{ route('articles.show', $article->slug) }}" class="hover:text-blue-600">
                        {{ $article->title }}
                    </a>
                </h3>
                <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                    {{ Str::limit(strip_tags($article->content), 100) }}
                </p>
                <div class="flex justify-between items-center text-xs text-gray-500">
                    <span>{{ $article->user->name }}</span>
                    <span>{{ $article->created_at->format('d M Y') }}</span>
                </div>
            </div>
        </article>
        @empty
        <div class="col-span-full text-center py-12">
            <p class="text-gray-500 text-lg">Tidak ada artikel dalam kategori ini.</p>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mb-8">
        {{ $articles->links() }}
    </div>
</div>
@endsection
