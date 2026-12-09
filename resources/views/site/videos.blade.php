@extends('layouts.site')

@section('title', __('site.videos.title'))
@section('description', __('site.videos.lead'))

@if ($videos->isEmpty())
    @section('noindex', '1')
@elseif ($videoSchema = \App\Support\Seo\JsonLd::videos($videos))
    @push('schema')
        {{ \App\Support\Seo\JsonLd::script($videoSchema) }}
    @endpush
@endif

@section('content')
    @include('site.partials.page-hero', [
        'title' => __('site.videos.title'),
        'lead' => __('site.videos.lead'),
        'crumbs' => [__('site.nav.videos') => null],
        'variant' => 'air',
    ])
    <section class="videos page-section">
        <div class="container">
            @if ($videos->isNotEmpty())
                @include('site.partials.videos-grid')
            @else
                <p class="empty-state">{{ __('site.videos.empty') }}</p>
            @endif
        </div>
    </section>
@endsection
