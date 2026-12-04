@extends('layouts.site')

@section('content')
    @include('site.partials.hero')
    @include('site.partials.credentials')

    {{-- Services --}}
    <section class="services" id="services">
        <svg class="big-tree" viewBox="0 0 200 180" data-lungs="big" aria-hidden="true"></svg>
        <div class="container">
            <div class="split-head">
                <div class="section-head" data-reveal>
                    <p class="eyebrow"><span class="breath-dot"></span><span>{{ __('site.services.eyebrow') }}</span></p>
                    <h2>{{ __('site.services.title') }}</h2>
                </div>
                <p class="lead" data-reveal style="--d:.15s">{{ __('site.services.lead') }}</p>
            </div>
            @include('site.partials.services-grid', ['services' => $featuredServices])
        </div>
    </section>

    {{-- About + career --}}
    <section class="about" id="about">
        <div class="container about-grid">
            <div class="about-copy">
                <div class="section-head" data-reveal>
                    <p class="eyebrow"><span class="breath-dot"></span><span>{{ __('site.about.eyebrow') }}</span></p>
                    <h2>{{ __('site.about.title') }}</h2>
                </div>
                @if ($doctor->short_bio)
                    <p data-reveal style="--d:.1s">{{ $doctor->short_bio }}</p>
                @endif
                <div class="cta-row" data-reveal style="--d:.3s">
                    <a class="btn btn-green magnetic" href="{{ localized_route('appointment') }}#serial-form">{{ __('site.cta.book') }}</a>
                    <a class="btn btn-ghost" href="{{ localized_route('about') }}">{{ __('site.cta.read_more') }}</a>
                </div>
            </div>
            @include('site.partials.timeline')
        </div>
    </section>

    {{-- Chamber --}}
    @foreach ($chambers as $chamber)
        <section class="chamber" @if ($loop->first) id="chamber" @endif>
            <div class="container">
                @if ($loop->first)
                    <div class="section-head center" data-reveal>
                        <p class="eyebrow"><span class="breath-dot"></span><span>{{ __('site.chamber.eyebrow') }}</span></p>
                        <h2>{{ __('site.chamber.title') }}</h2>
                    </div>
                @endif
                @include('site.partials.chamber-card', ['chamber' => $chamber])
            </div>
        </section>
    @endforeach

    {{-- Videos (only when the admin has featured some) --}}
    @if ($videos->isNotEmpty())
        <section class="videos" id="videos">
            <div class="container">
                <div class="split-head">
                    <div class="section-head" data-reveal>
                        <p class="eyebrow"><span class="breath-dot"></span><span>{{ __('site.videos.eyebrow') }}</span></p>
                        <h2>{{ __('site.videos.title') }}</h2>
                    </div>
                    <p class="lead" data-reveal style="--d:.15s">{{ __('site.videos.lead') }}</p>
                </div>
                @include('site.partials.videos-grid')
            </div>
        </section>
    @endif

    {{-- Reviews (only consented, published ones) --}}
    @if ($reviews->isNotEmpty())
        <section class="reviews" id="reviews">
            <div class="container">
                <div class="split-head">
                    <div class="section-head" data-reveal>
                        <p class="eyebrow"><span class="breath-dot"></span><span>{{ __('site.reviews.eyebrow') }}</span></p>
                        <h2>{{ __('site.reviews.title') }}</h2>
                    </div>
                    @if ($general->google_reviews_url)
                        <a class="btn btn-ghost" href="{{ $general->google_reviews_url }}" target="_blank" rel="noopener" data-reveal style="--d:.15s"><x-ui-icon name="star" /><span>{{ __('site.cta.google_reviews') }}</span></a>
                    @endif
                </div>
            </div>
            <div class="marquee" data-reveal>
                <div class="marquee-track">
                    @foreach ($reviews as $review)
                        @include('site.partials.review-card')
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @include('site.partials.appointment')

    @if ($faqs->isNotEmpty())
        <section class="faq" id="faq">
            <div class="container faq-grid">
                <div class="section-head" data-reveal>
                    <p class="eyebrow"><span class="breath-dot"></span><span>{{ __('site.faq.eyebrow') }}</span></p>
                    <h2>{{ __('site.faq.title') }}</h2>
                    <p class="lead">{{ __('site.faq.lead') }}</p>
                </div>
                @include('site.partials.faq-list')
            </div>
        </section>
    @endif
@endsection
