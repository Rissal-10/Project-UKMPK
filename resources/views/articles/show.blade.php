@extends('layouts.app')

@section('title', $article->title)

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Article Content -->
    <div class="lg:col-span-2">
        <article class="bg-white rounded-lg shadow-lg p-8">
            <!-- Header -->
            <header class="mb-8 pb-6 border-b">
                <a href="{{ route('articles.category', $article->category->slug) }}"
                   class="inline-block px-4 py-2 bg-blue-100 text-blue-600 rounded-full text-sm font-medium mb-4">
                    {{ $article->category->name }}
                </a>
                <h1 class="text-4xl font-bold mb-4">{{ $article->title }}</h1>
                <div class="flex flex-col md:flex-row md:items-center md:justify-between text-gray-600">
                    <div>
                        <p class="font-medium">{{ $article->user->name }}</p>
                        <p class="text-sm">{{ $article->created_at->format('d F Y H:i') }}</p>
                    </div>
                    @if($article->updated_at !== $article->created_at)
                    <p class="text-sm mt-2 md:mt-0">Diperbarui: {{ $article->updated_at->format('d F Y H:i') }}</p>
                    @endif
                </div>
            </header>

            <!-- Featured Image -->
            @if($article->thumbnail)
            <div class="mb-8">
                <img src="{{ asset('storage/' . $article->thumbnail) }}" alt="{{ $article->title }}"
                     class="w-full h-96 object-cover rounded-lg">
            </div>
            @endif

            <!-- Content -->
            <div class="prose prose-lg max-w-none mb-8">
                {!! nl2br(e($article->content)) !!}
            </div>

            <!-- Share Section -->
            <div class="border-t border-b py-6 my-8">
                <p class="text-gray-600 mb-4">Bagikan artikel ini:</p>
                <div class="flex gap-4">
                    <a href="https://twitter.com/intent/tweet?text={{ urlencode($article->title) }}&url={{ urlencode(route('articles.show', $article->slug)) }}"
                       class="px-4 py-2 bg-blue-400 text-white rounded hover:bg-blue-500" target="_blank">
                        Twitter
                    </a>
                    <a href="https://www.facebook.com/share.php?u={{ urlencode(route('articles.show', $article->slug)) }}"
                       class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700" target="_blank">
                        Facebook
                    </a>
                </div>
            </div>

            <!-- Comments Section -->
            <section class="mt-12">
                <h2 class="text-2xl font-bold mb-6">💬 Komentar ({{ $article->approvedComments()->count() }})</h2>

                <!-- Comment Form -->
                <div class="bg-gray-50 rounded-lg p-6 mb-8">
                    <h3 class="text-lg font-bold mb-4">Tinggalkan Komentar</h3>
                    <form action="{{ route('comments.store', $article) }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nama</label>
                            <input type="text" id="name" name="name" required value="{{ old('name') }}"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                            @error('name')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                            <input type="email" id="email" name="email" required value="{{ old('email') }}"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                            @error('email')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="body" class="block text-sm font-medium text-gray-700 mb-2">Komentar</label>
                            <textarea id="body" name="body" rows="4" required value="{{ old('body') }}"
                                      class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"></textarea>
                            @error('body')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                        </div>
                        <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            Kirim Komentar
                        </button>
                    </form>
                </div>

                <!-- Comments List -->
                <div class="space-y-6">
                    @forelse($article->approvedComments as $comment)
                    <div class="border-l-4 border-blue-600 pl-4 py-2">
                        <div class="flex justify-between">
                            <div>
                                <p class="font-bold">{{ $comment->name }}</p>
                                <p class="text-sm text-gray-500">{{ $comment->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                        <p class="text-gray-700 mt-2">{{ $comment->body }}</p>
                    </div>
                    @empty
                    <p class="text-gray-500 text-center py-6">Belum ada komentar. Jadilah yang pertama berkomentar!</p>
                    @endforelse
                </div>
            </section>
        </article>
    </div>

    <!-- Sidebar -->
    <aside class="lg:col-span-1 space-y-6">
        <!-- Author Card -->
        <div class="bg-white rounded-lg shadow-lg p-6">
            <h3 class="text-lg font-bold mb-4">✍️ Tentang Penulis</h3>
            <div class="text-center">
                <div class="w-16 h-16 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full mx-auto mb-4 flex items-center justify-center">
                    <span class="text-white text-2xl">{{ substr($article->user->name, 0, 1) }}</span>
                </div>
                <p class="font-bold">{{ $article->user->name }}</p>
                <p class="text-sm text-gray-500">{{ ucfirst($article->user->role) }}</p>
            </div>
        </div>

        <!-- Related Articles -->
        @if($relatedArticles->count() > 0)
        <div class="bg-white rounded-lg shadow-lg p-6">
            <h3 class="text-lg font-bold mb-4">📚 Artikel Terkait</h3>
            <ul class="space-y-4">
                @foreach($relatedArticles as $related)
                <li>
                    <a href="{{ route('articles.show', $related->slug) }}"
                       class="text-blue-600 hover:text-blue-800 font-medium text-sm line-clamp-2">
                        {{ $related->title }}
                    </a>
                    <p class="text-xs text-gray-500 mt-1">{{ $related->created_at->format('d M Y') }}</p>
                </li>
                @endforeach
            </ul>
        </div>
        @endif

        <!-- Categories Widget -->
        <div class="bg-white rounded-lg shadow-lg p-6">
            <h3 class="text-lg font-bold mb-4">📂 Kategori</h3>
            <ul class="space-y-2">
                @foreach($categories as $category)
                <li>
                    <a href="{{ route('articles.category', $category->slug) }}"
                       class="text-blue-600 hover:text-blue-800 text-sm">
                        {{ $category->name }}
                    </a>
                </li>
                @endforeach
            </ul>
        </div>
    </aside>
</div>
@endsection
