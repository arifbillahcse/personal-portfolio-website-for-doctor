@extends('layouts.site')

@section('title', __('site.articles.title'))
@section('description', __('site.articles.lead'))

@if ($articles->isEmpty())
    @section('noindex', '1')
@endif

@section('content')
    @include('site.partials.page-hero', [
        'title' => __('site.articles.title'),
        'lead' => __('site.articles.lead'),
        'crumbs' => [__('site.nav.articles') => null],
        'variant' => 'breath',
    ])
    <section class="page-section alt">
        <div class="container">
            @if ($articles->isNotEmpty())
                <div class="article-grid" data-stagger>
                    @foreach ($articles as $article)
                        @include('site.articles.card')
                    @endforeach
                </div>
                <div style="margin-top:32px">{{ $articles->links() }}</div>
            @else
                <p class="empty-state">{{ __('site.articles.empty') }}</p>
            @endif
        </div>
    </section>
@endsection
