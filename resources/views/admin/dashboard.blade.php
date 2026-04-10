@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<!-- Stats Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Total Artikel</p>
                <p class="text-3xl font-bold text-blue-600">{{ $totalArticles }}</p>
            </div>
            <span class="text-4xl">📰</span>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Artikel Dipublikasikan</p>
                <p class="text-3xl font-bold text-green-600">{{ $publishedArticles }}</p>
            </div>
            <span class="text-4xl">✅</span>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Artikel Draft</p>
                <p class="text-3xl font-bold text-yellow-600">{{ $draftArticles }}</p>
            </div>
            <span class="text-4xl">✏️</span>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Kategori</p>
                <p class="text-3xl font-bold text-purple-600">{{ $totalCategories }}</p>
            </div>
            <span class="text-4xl">📂</span>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Total Komentar</p>
                <p class="text-3xl font-bold text-indigo-600">{{ $totalComments }}</p>
            </div>
            <span class="text-4xl">💬</span>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Komentar Pending</p>
                <p class="text-3xl font-bold text-red-600">{{ $pendingComments }}</p>
            </div>
            <span class="text-4xl">⏳</span>
        </div>
    </div>
</div>

<!-- Recent Content -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Recent Articles -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b">
            <h3 class="text-lg font-bold">📝 Artikel Terbaru</h3>
        </div>
        <div class="divide-y">
            @forelse($recentArticles as $article)
            <div class="px-6 py-4 hover:bg-gray-50">
                <div class="flex justify-between items-start mb-1">
                    <a href="{{ route('admin.articles.edit', $article) }}" class="font-medium text-blue-600 hover:text-blue-800">
                        {{ Str::limit($article->title, 30) }}
                    </a>
                    <span class="px-2 py-1 text-xs rounded {{ $article->status === 'published' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                        {{ ucfirst($article->status) }}
                    </span>
                </div>
                <p class="text-sm text-gray-500">{{ $article->user->name }} • {{ $article->created_at->format('d M Y') }}</p>
            </div>
            @empty
            <div class="px-6 py-4 text-gray-500 text-center">Tidak ada artikel</div>
            @endforelse
        </div>
        <div class="px-6 py-3 bg-gray-50 border-t">
            <a href="{{ route('admin.articles.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                Lihat semua artikel →
            </a>
        </div>
    </div>

    <!-- Recent Comments -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b">
            <h3 class="text-lg font-bold">💬 Komentar Terbaru</h3>
        </div>
        <div class="divide-y">
            @forelse($recentComments as $comment)
            <div class="px-6 py-4 hover:bg-gray-50">
                <div class="flex justify-between items-start mb-1">
                    <div class="font-medium">{{ $comment->name }}</div>
                    <span class="px-2 py-1 text-xs rounded {{ $comment->is_approved ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                        {{ $comment->is_approved ? 'Disetujui' : 'Pending' }}
                    </span>
                </div>
                <p class="text-sm text-gray-700 mb-1">{{ Str::limit($comment->body, 50) }}</p>
                <p class="text-xs text-gray-500">Di: {{ Str::limit($comment->article->title, 30) }} • {{ $comment->created_at->format('d M Y') }}</p>
            </div>
            @empty
            <div class="px-6 py-4 text-gray-500 text-center">Tidak ada komentar</div>
            @endforelse
        </div>
        <div class="px-6 py-3 bg-gray-50 border-t">
            <a href="{{ route('admin.comments.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                Lihat semua komentar →
            </a>
        </div>
    </div>
</div>
@endsection
