@extends('layouts.site')

@php
    // About standfirst: the first paragraph of the full bio (the short bio is already in the hero).
    $standfirst = $doctor->bio && preg_match('/<p[^>]*>(.*?)<\/p>/su', (string) $doctor->bio, $m)
        ? trim(html_entity_decode(strip_tags($m[1]), ENT_QUOTES | ENT_HTML5))
        : (string) $doctor->short_bio;
@endphp

@section('content')
    @include('site.partials.hero')
    @include('site.partials.moments')

    {{-- Services --}}
    <section class="services" id="services">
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

    {{-- About, as a night "magazine spread": a full-bleed photo running off the top and right
         edges, the intro and sign-off beside it, the surname as a faint outline behind, and the
         credentials as a bento along the foot. --}}
    @php
        $years = $doctor->yearsInPractice();
        // The last two words of the title in brass italic: "... to *chest medicine*".
        $aboutWords = preg_split('/\s+/u', trim(__('site.about.title')));
        $aboutEnd = implode(' ', array_splice($aboutWords, -2));
        $aboutStart = implode(' ', $aboutWords);
        // Monogram from the English name, skipping initials such as "A.K.M.": "Mostafa Hossain" -> "MH".
        $monogram = collect(preg_split('/\s+/u', (string) $doctor->getTranslation('name', 'en')))
            ->reject(fn ($word) => $word === '' || str_contains($word, '.'))
            ->take(-2)->map(fn ($word) => mb_strtoupper(mb_substr($word, 0, 1)))->implode('');
        $surname = \Illuminate\Support\Str::afterLast(trim((string) $doctor->name), ' ');
    @endphp
    <section class="about-spread" id="about" data-mark="{{ $surname }}">
        <figure @class(['as-photo', 'is-default' => ! $doctor->hasAboutPhoto()]) data-reveal>
            <img src="{{ $doctor->aboutPhotoUrl('large') }}" @if ($srcset = $doctor->imageSrcset('about_photo')) srcset="{{ $srcset }}" sizes="(max-width: 960px) 100vw, 50vw" @endif alt="{{ $doctor->fullName() }}" loading="lazy" decoding="async">
            <span class="as-photo-line" aria-hidden="true"></span>
        </figure>

        @if ($years)
            <p class="as-years" data-reveal style="--d:.5s"><strong>{{ local_digits($years) }}+</strong><span>{{ __('site.about.years') }}</span></p>
        @endif

        <div class="as-copy">
            <div class="section-head on-dark" data-reveal>
                <p class="eyebrow"><span class="breath-dot"></span><span>{{ __('site.about.eyebrow') }}</span></p>
                <h2>@if ($aboutStart !== ''){{ $aboutStart }} @endif<em>{{ $aboutEnd }}</em></h2>
            </div>
            @if ($standfirst !== '')
                <p class="as-lead" data-reveal style="--d:.12s">{{ $standfirst }}</p>
            @endif
            <div class="as-sign" data-reveal style="--d:.2s">
                @if ($monogram !== '')
                    <span class="as-monogram" aria-hidden="true">{{ $monogram }}</span>
                @endif
                <p>
                    <strong>{{ $doctor->fullName() }}</strong>
                    <span>{{ $doctor->specialty }}</span>
                    @if ($doctor->registration_number)
                        <span class="as-reg">{{ __('site.about.registration', ['number' => $doctor->registration_number]) }}</span>
                    @endif
                </p>
            </div>
            <div class="cta-row on-dark" data-reveal style="--d:.28s">
                <a class="btn btn-white" href="{{ localized_route('about') }}"><span>{{ __('site.cta.read_more') }}</span><x-ui-icon name="arrow" /></a>
                <a class="btn btn-ghost" href="{{ localized_route('appointment') }}#serial-form">{{ __('site.cta.book') }}</a>
            </div>
        </div>

        <div class="as-creds">
            @include('site.partials.about-credentials')
        </div>
    </section>

    {{-- Chamber --}}
    @foreach ($chambers as $chamber)
        <section class="chamber" @if ($loop->first) id="chamber" @endif>
            <div class="container">
                @if ($loop->first)
                    <div class="split-head">
                        <div class="section-head" data-reveal>
                            <p class="eyebrow"><span class="breath-dot"></span><span>{{ __('site.chamber.eyebrow') }}</span></p>
                            <h2>{{ __('site.chamber.title') }}</h2>
                        </div>
                        <p class="lead" data-reveal style="--d:.15s">{{ implode(' · ', $chamberHours) }}</p>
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
                    <div class="section-head on-dark" data-reveal>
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
                <div class="faq-aside">
                    <div class="section-head" data-reveal>
                        <p class="eyebrow"><span class="breath-dot"></span><span>{{ __('site.faq.eyebrow') }}</span></p>
                        <h2>{{ __('site.faq.title') }}</h2>
                        <p class="lead">{{ __('site.faq.lead') }}</p>
                    </div>
                    @if ($phones)
                        <div class="faq-ask" data-reveal style="--d:.15s">
                            <p class="faq-ask-title">{{ __('site.faq.ask_title') }}</p>
                            <p>{{ __('site.faq.ask_text') }}</p>
                            <div class="faq-ask-phones">
                                @foreach ($phones as $phone)
                                    <a href="tel:{{ \App\Support\BangladeshPhone::toE164($phone) }}"><x-ui-icon name="phone" /><span>{{ \App\Support\BangladeshPhone::format($phone, $locale) }}</span></a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
                @include('site.partials.faq-list')
            </div>
        </section>
    @endif
@endsection
