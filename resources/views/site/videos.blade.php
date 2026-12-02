@extends('layouts.site')

@section('title', __('site.videos.title'))
@section('description', __('site.videos.lead'))

@section('content')
    @include('site.partials.page-hero', [
        'title' => __('site.videos.title'),
        'lead' => __('site.videos.lead'),
        'crumbs' => [__('site.nav.videos') => null],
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
