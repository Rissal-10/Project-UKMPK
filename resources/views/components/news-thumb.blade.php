@props(['article', 'class' => ''])

@if($article->thumbnail)
    <img src="{{ asset('storage/' . $article->thumbnail) }}" alt="{{ $article->title }}"
         {{ $attributes->merge(['class' => 'aspect-video w-full object-cover ' . $class]) }}>
@else
    <div {{ $attributes->merge(['class' => 'thumb-placeholder ' . $class]) }}>Berita</div>
@endif
