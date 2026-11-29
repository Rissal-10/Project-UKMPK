@extends('layouts.app')

@section('title', $article->title)

@section('content')
<div class="grid gap-10 lg:grid-cols-12 lg:gap-12">
    <article class="lg:col-span-8">
        <header class="border-b border-neutral-200 pb-6">
            <a href="{{ route('articles.category', $article->category->slug) }}" class="badge-category">{{ $article->category->name }}</a>
            <h1 class="mt-3 text-2xl font-black leading-tight text-ink-900 md:text-4xl">{{ $article->title }}</h1>
            <p class="mt-4 text-sm text-ink-500">
                <span class="font-semibold text-ink-900">{{ $article->user->name }}</span>
                · {{ $article->created_at->translatedFormat('d F Y, H:i') }} WIB
                @if($article->updated_at->ne($article->created_at))
                    · Diperbarui {{ $article->updated_at->diffForHumans() }}
                @endif
            </p>
        </header>

        @if($article->thumbnail)
            <figure class="my-6 overflow-hidden">
                <img src="{{ asset('storage/' . $article->thumbnail) }}" alt="{{ $article->title }}"
                     class="aspect-video w-full object-cover">
            </figure>
        @endif

        <div class="article-content">
            {!! \App\Support\ArticleContentFormatter::toHtml($article->content) !!}
        </div>

        <div class="mt-8 flex flex-wrap items-center gap-3 border-y border-neutral-200 py-5">
            <span class="text-xs font-bold uppercase tracking-wide text-ink-500">Bagikan</span>
            <a href="https://twitter.com/intent/tweet?text={{ urlencode($article->title) }}&url={{ urlencode(route('articles.show', $article->slug)) }}"
               class="btn-outline px-3 py-1.5" target="_blank" rel="noopener">X</a>
            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('articles.show', $article->slug)) }}"
               class="btn-outline px-3 py-1.5" target="_blank" rel="noopener">Facebook</a>
        </div>

        <section class="mt-10">
            <h2 class="section-heading mb-6">Komentar ({{ $article->approvedComments->count() }})</h2>

            <div class="border border-neutral-200 bg-neutral-50 p-5 md:p-6">
                <p class="text-xs font-bold uppercase tracking-wide text-ink-900">Tulis komentar</p>
                <form action="{{ route('comments.store', $article) }}" method="POST" class="mt-4 space-y-4">
                    @csrf
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="name" class="mb-1 block text-xs font-semibold uppercase text-ink-500">Nama</label>
                            <input type="text" id="name" name="name" required value="{{ old('name') }}" class="input-field">
                            @error('name')<p class="mt-1 text-sm text-brand-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="email" class="mb-1 block text-xs font-semibold uppercase text-ink-500">Email</label>
                            <input type="email" id="email" name="email" required value="{{ old('email') }}" class="input-field">
                            @error('email')<p class="mt-1 text-sm text-brand-600">{{ $message }}</p>@enderror
                        </div>
                    </div>
                    <div>
                        <label for="body" class="mb-1 block text-xs font-semibold uppercase text-ink-500">Komentar</label>
                        <textarea id="body" name="body" rows="4" required class="input-field">{{ old('body') }}</textarea>
                        @error('body')<p class="mt-1 text-sm text-brand-600">{{ $message }}</p>@enderror
                    </div>
                    <button type="submit" class="btn-primary">Kirim</button>
                </form>
            </div>

            <div class="mt-8 space-y-4">
                @forelse($article->approvedComments as $comment)
                <div class="border-l-2 border-brand-600 bg-white py-2 pl-4">
                    <p class="font-bold text-ink-900">{{ $comment->name }}</p>
                    <p class="text-xs text-ink-500">{{ $comment->created_at->diffForHumans() }}</p>
                    <p class="mt-2 text-sm text-ink-600">{{ $comment->body }}</p>
                </div>
                @empty
                <p class="py-6 text-center text-sm text-ink-500">Belum ada komentar.</p>
                @endforelse
            </div>
        </section>
    </article>

    <aside class="space-y-8 lg:col-span-4">
        <div class="border border-neutral-200 p-5">
            <p class="text-xs font-bold uppercase tracking-wide text-ink-500">Penulis</p>
            <p class="mt-2 text-lg font-bold text-ink-900">{{ $article->user->name }}</p>
            <p class="text-sm capitalize text-ink-500">{{ $article->user->role }}</p>
        </div>

        @if($relatedArticles->count() > 0)
        <div>
            <h3 class="section-heading mb-4">Artikel Terkait</h3>
            <ul class="space-y-4">
                @foreach($relatedArticles as $related)
                <li class="card-hover flex gap-3 border-b border-neutral-100 pb-4 last:border-0">
                    <a href="{{ route('articles.show', $related->slug) }}" class="w-24 shrink-0">
                        <x-news-thumb :article="$related" class="aspect-square h-16 w-full" />
                    </a>
                    <div class="min-w-0">
                        <a href="{{ route('articles.show', $related->slug) }}" class="line-clamp-3 text-sm font-bold news-title">{{ $related->title }}</a>
                        <p class="mt-1 text-xs text-ink-500">{{ $related->created_at->format('d M Y') }}</p>
                    </div>
                </li>
                @endforeach
            </ul>
        </div>
        @endif
    </aside>
</div>
@endsection
