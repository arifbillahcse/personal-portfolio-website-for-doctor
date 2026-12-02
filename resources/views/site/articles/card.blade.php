@php($cover = $article->getFirstMedia('cover'))
<a class="article-card" href="{{ localized_route('articles.show', ['slug' => $article->slug]) }}">
    <div class="ac-img">@if ($cover)<img src="{{ $cover->getUrl('card') }}" alt="" loading="lazy">@endif</div>
    <div class="ac-body">
        <p class="article-meta">{{ collect([$article->category?->name, local_digits($article->published_at->locale(app()->getLocale())->translatedFormat('j F Y'))])->filter()->implode(' · ') }}</p>
        <h3>{{ $article->title }}</h3>
        @if ($article->excerpt)<p>{{ $article->excerpt }}</p>@endif
    </div>
</a>
