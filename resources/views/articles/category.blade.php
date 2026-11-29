@extends('layouts.app')

@section('title', $category->name)

@section('content')
<div class="space-y-8">
    <header class="border-b-2 border-brand-600 bg-brand-50 px-5 py-6 md:px-8">
        <p class="text-xs font-bold uppercase tracking-widest text-brand-600">Kategori</p>
        <h1 class="mt-1 text-3xl font-black uppercase text-ink-900 md:text-4xl">{{ $category->name }}</h1>
        <p class="mt-2 text-sm text-ink-500">{{ $articles->total() }} artikel</p>
    </header>

    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @forelse($articles as $article)
        <article class="portal-reveal card-hover group">
            <a href="{{ route('articles.show', $article->slug) }}" class="block overflow-hidden">
                <x-news-thumb :article="$article" />
            </a>
            <div class="pt-3">
                <span class="badge-category">{{ $article->category->name }}</span>
                <h2 class="mt-1.5 line-clamp-3 text-base font-bold">
                    <a href="{{ route('articles.show', $article->slug) }}" class="news-title">{{ $article->title }}</a>
                </h2>
                <p class="mt-2 line-clamp-2 text-sm text-ink-500">{{ Str::limit(strip_tags($article->content), 90) }}</p>
                <p class="mt-2 text-xs text-ink-500">{{ $article->user->name }} · {{ $article->created_at->format('d M Y') }}</p>
            </div>
        </article>
        @empty
        <p class="col-span-full py-16 text-center text-ink-500">Belum ada artikel dalam kategori ini.</p>
        @endforelse
    </div>

    <div class="border-t border-neutral-200 pt-6">{{ $articles->links() }}</div>
</div>
@endsection
