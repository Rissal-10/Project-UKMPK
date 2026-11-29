@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
@php($lead = $headlines->first())

<div class="space-y-10 md:space-y-14">
    @if($lead)
    {{-- BERITA UTAMA --}}
    <section class="portal-reveal">
        <h2 class="section-heading mb-5">Berita Utama</h2>
        <div class="grid gap-6 lg:grid-cols-12 lg:gap-8">
            <article class="card-hover lg:col-span-7">
                <a href="{{ route('articles.show', $lead->slug) }}" class="portal-hero-thumb block overflow-hidden">
                    <x-news-thumb :article="$lead" class="aspect-[16/10] lg:aspect-[16/9]" />
                </a>
                <div class="mt-4 md:mt-5">
                    <a href="{{ route('articles.category', $lead->category->slug) }}" class="badge-category">{{ $lead->category->name }}</a>
                    <h3 class="mt-2">
                        <a href="{{ route('articles.show', $lead->slug) }}" class="news-title-lg hover:text-brand-600">{{ $lead->title }}</a>
                    </h3>
                    <p class="mt-3 line-clamp-2 text-sm text-ink-500">{{ Str::limit(strip_tags($lead->content), 160) }}</p>
                    <p class="mt-2 text-xs text-ink-500">{{ $lead->created_at->diffForHumans() }}</p>
                </div>
            </article>

            <aside class="space-y-5 lg:col-span-5">
                @foreach($headlines->skip(1)->take(3) as $item)
                <article class="card-hover flex gap-4 border-b border-neutral-100 pb-5 last:border-0 last:pb-0">
                    <a href="{{ route('articles.show', $item->slug) }}" class="w-[140px] shrink-0 overflow-hidden">
                        <x-news-thumb :article="$item" class="aspect-square h-[100px] w-full" />
                    </a>
                    <div class="min-w-0 flex-1">
                        <a href="{{ route('articles.category', $item->category->slug) }}" class="badge-category-muted">{{ $item->category->name }}</a>
                        <h4 class="mt-1 line-clamp-3 text-sm font-bold leading-snug">
                            <a href="{{ route('articles.show', $item->slug) }}" class="news-title">{{ $item->title }}</a>
                        </h4>
                    </div>
                </article>
                @endforeach
            </aside>
        </div>
    </section>
    @endif

    <div class="portal-reveal grid gap-10 lg:grid-cols-12 lg:gap-10">
        {{-- TERBARU --}}
        <section class="lg:col-span-8">
            <div class="mb-5 flex items-end justify-between gap-4">
                <h2 class="section-heading">Terbaru</h2>
            </div>
            <div class="grid gap-6 sm:grid-cols-2">
                @forelse($articles as $article)
                <article class="portal-reveal card-hover group">
                    <a href="{{ route('articles.show', $article->slug) }}" class="block overflow-hidden">
                        <x-news-thumb :article="$article" />
                    </a>
                    <div class="pt-3">
                        <a href="{{ route('articles.category', $article->category->slug) }}" class="badge-category">{{ $article->category->name }}</a>
                        <h3 class="mt-1.5 line-clamp-3 text-base font-bold">
                            <a href="{{ route('articles.show', $article->slug) }}" class="news-title">{{ $article->title }}</a>
                        </h3>
                        <p class="mt-1 text-xs text-ink-500">{{ $article->created_at->format('d M Y, H:i') }} WIB</p>
                    </div>
                </article>
                @empty
                <p class="col-span-2 py-12 text-center text-ink-500">Belum ada artikel.</p>
                @endforelse
            </div>
            <div class="mt-8 border-t border-neutral-200 pt-6">{{ $articles->links() }}</div>
        </section>

        {{-- TERPOPULER --}}
        <aside class="lg:col-span-4">
            <h2 class="section-heading mb-5">Terpopuler</h2>
            <ol class="space-y-0 divide-y divide-neutral-100">
                @foreach($popular as $index => $item)
                <li class="card-hover flex gap-4 py-4 first:pt-0">
                    <span class="popular-num w-10 shrink-0 pt-1 text-right">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                    <div class="min-w-0">
                        <a href="{{ route('articles.category', $item->category->slug) }}" class="badge-category-muted">{{ $item->category->name }}</a>
                        <h4 class="mt-1 line-clamp-3 text-sm font-bold leading-snug">
                            <a href="{{ route('articles.show', $item->slug) }}" class="news-title">{{ $item->title }}</a>
                        </h4>
                    </div>
                </li>
                @endforeach
            </ol>
        </aside>
    </div>
</div>
@endsection
