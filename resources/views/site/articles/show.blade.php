@extends('layouts.site')

@section('title', (string) ($article->seo_title ?: $article->title))
@section('description', (string) ($article->seo_description ?: $article->excerpt))

@php
    $date = fn ($d) => local_digits($d->locale(app()->getLocale())->translatedFormat('j F Y'));
    $cover = $article->imageUrl('cover', 'large');
@endphp

@push('schema')
    {{ \App\Support\Seo\JsonLd::script(\App\Support\Seo\JsonLd::article($article)) }}
@endpush

@if ($preview ?? false)
    @section('noindex', '1')
@endif

@section('content')
    @if ($preview ?? false)
        <div class="announcement" role="status">{{ __('site.articles.preview_banner') }}</div>
    @endif
    @include('site.partials.page-hero', [
        'title' => $article->title,
        'lead' => $article->excerpt,
        'crumbs' => [__('site.nav.articles') => localized_route('articles.index'), $article->title => null],
    ])
    <section class="page-section">
        <div class="container two-col">
            <article>
                @if ($article->published_at)
                    <p class="article-meta" style="margin-bottom:20px">{{ __('site.articles.published', ['date' => $date($article->published_at)]) }}</p>
                @endif
                @if ($article->medically_reviewed_at)
                    <p class="reviewed-badge" style="margin-bottom:24px"><x-ui-icon name="check" />{{ __('site.articles.reviewed', ['name' => $doctor->fullName(), 'date' => $date($article->medically_reviewed_at)]) }}</p>
                @endif
                @if ($cover)
                    <figure class="cover"><img src="{{ $cover }}" srcset="{{ $article->imageSrcset('cover') }}" sizes="(max-width: 960px) 100vw, 760px" alt="" loading="lazy"></figure>
                @endif
                <div class="prose">{!! \Illuminate\Support\Str::sanitizeHtml((string) $article->body) !!}</div>
            </article>
            <aside class="sidebar">
                <div class="side-card dark">
                    <h2>{{ __('site.services.cta_title') }}</h2>
                    <p>{{ __('site.services.cta_text') }}</p>
                    <div class="cta-row"><a class="btn btn-green" href="{{ localized_route('appointment') }}#serial-form">{{ __('site.cta.book') }}</a></div>
                </div>
                @if ($related->isNotEmpty())
                    <nav class="side-card">
                        <div class="link-list">
                            @foreach ($related as $r)
                                <a href="{{ localized_route('articles.show', ['slug' => $r->slug]) }}"><span>{{ $r->title }}</span><span aria-hidden="true">→</span></a>
                            @endforeach
                        </div>
                    </nav>
                @endif
            </aside>
        </div>
    </section>
@endsection
