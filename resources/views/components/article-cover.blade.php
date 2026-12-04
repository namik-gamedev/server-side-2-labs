@props(['article', 'imageRoute', 'loading' => 'lazy'])

<a {{ $attributes->class(['cover-link']) }}
    href="{{ $imageRoute }}" aria-label="Увеличить обложку статьи «{{ $article->title }}»">
    <img src="{{ $article->imageUrl(preview: true) }}" alt="" loading="{{ $loading }}" decoding="async">
    <span class="cover-action" aria-hidden="true">⤢</span>
</a>
