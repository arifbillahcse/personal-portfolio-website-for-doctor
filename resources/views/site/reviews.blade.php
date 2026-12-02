@extends('layouts.site')

@section('title', __('site.reviews.title'))

@if ($reviews->isEmpty())
    @section('noindex', '1')
@endif

@section('content')
    @include('site.partials.page-hero', [
        'title' => __('site.reviews.title'),
        'crumbs' => [__('site.nav.reviews') => null],
    ])
    <section class="page-section alt">
        <div class="container">
            @if ($average)
                <p class="review-summary" data-reveal>
                    <span class="stars" aria-hidden="true">{{ str_repeat('★', (int) round($average)) }}</span>
                    {{ __('site.review_summary', ['average' => local_digits(number_format($average, 1)), 'count' => local_digits($ratedCount)]) }}
                </p>
            @endif
            @if ($reviews->isNotEmpty())
                <div class="review-grid" data-stagger>
                    @foreach ($reviews as $review)
                        @include('site.partials.review-card')
                    @endforeach
                </div>
            @else
                <p class="empty-state">{{ __('site.reviews.empty') }}</p>
            @endif
            @if ($general->google_reviews_url)
                <p style="margin-top:28px;text-align:center"><a class="btn btn-ghost" href="{{ $general->google_reviews_url }}" target="_blank" rel="noopener"><x-ui-icon name="star" /><span>{{ __('site.cta.google_reviews') }}</span></a></p>
            @endif
        </div>
    </section>
@endsection
