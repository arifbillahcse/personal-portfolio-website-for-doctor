@extends('layouts.site')

@php
    // About standfirst: the first paragraph of the full bio (the short bio is already in the hero).
    $standfirst = $doctor->bio && preg_match('/<p[^>]*>(.*?)<\/p>/su', (string) $doctor->bio, $m)
        ? trim(html_entity_decode(strip_tags($m[1]), ENT_QUOTES | ENT_HTML5))
        : (string) $doctor->short_bio;
@endphp

@section('content')
    @include('site.partials.hero')
    @include('site.partials.visit')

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

    {{-- About, "Breath": the intro and qualifications beside a drawing of the chest (ribs, lungs
         and the bronchial tree, drawn by site.js into svg[data-chest]) with the About photo in an
         arch at its heart, then the first six services as tiles whose icons move. --}}
    @php
        $years = $doctor->yearsInPractice();
        // The last two words of the title in brass italic: "... to *chest medicine*".
        $aboutWords = preg_split('/\s+/u', trim(__('site.about.title')));
        $aboutEnd = implode(' ', array_splice($aboutWords, -2));
        $aboutStart = implode(' ', $aboutWords);
        // Degrees then fellowships as chips, the bracketed part set apart: "MD (Chest)" -> ["MD", "Chest"].
        $chips = $qualifications->map(fn ($q) => preg_match('/^(.*?)\s*\((.*)\)$/u', (string) $q->abbreviation, $m)
            ? [$m[1], $m[2]]
            : [(string) $q->abbreviation, '']);
    @endphp
    <section class="about-breath" id="about" data-motion>
        <div class="container">
            <div class="ab-grid">
                <div class="ab-copy">
                    <div class="section-head" data-reveal>
                        <p class="eyebrow"><span class="breath-dot"></span><span>{{ __('site.about.eyebrow') }}</span></p>
                        <h2>@if ($aboutStart !== ''){{ $aboutStart }} @endif<em>{{ $aboutEnd }}</em></h2>
                    </div>
                    @if ($standfirst !== '')
                        <p class="ab-lead" data-reveal style="--d:.1s">{{ $standfirst }}</p>
                    @endif
                    @if ($chips->isNotEmpty())
                        <ul class="ab-chips" aria-label="{{ __('site.creds.eyebrow') }}" data-stagger>
                            @foreach ($chips as [$main, $sub])
                                <li>{{ $main }}@if ($sub !== '') <i>({{ $sub }})</i>@endif</li>
                            @endforeach
                        </ul>
                    @endif
                    @if ($doctor->registration_number)
                        <p class="ab-reg">{{ __('site.about.registration', ['number' => $doctor->registration_number]) }}</p>
                    @endif
                    <div class="cta-row" data-reveal style="--d:.2s">
                        <a class="btn btn-blue" href="{{ localized_route('about') }}"><span>{{ __('site.cta.read_more') }}</span><x-ui-icon name="arrow" /></a>
                        <a class="btn btn-ghost" href="{{ localized_route('appointment') }}#serial-form">{{ __('site.cta.book') }}</a>
                    </div>
                </div>

                <div class="ab-visual">
                    <figure @class(['ab-photo', 'is-default' => ! $doctor->hasAboutPhoto()]) data-reveal style="--d:.15s">
                        <img src="{{ $doctor->aboutPhotoUrl('large') }}" @if ($srcset = $doctor->imageSrcset('about_photo')) srcset="{{ $srcset }}" sizes="(max-width: 960px) 460px, 500px" @endif alt="{{ $doctor->fullName() }}" loading="lazy" decoding="async">
                    </figure>
                    {{-- The seal on the photo's top-right corner: a turning ring of text around the breathing chest. --}}
                    <div class="ab-seal" data-reveal style="--d:.3s" aria-hidden="true">
                        <svg class="ab-seal-text" viewBox="0 0 200 200">
                            <defs><path id="ab-seal-path" d="M100 100m-84 0a84 84 0 1 1 168 0a84 84 0 1 1-168 0"/></defs>
                            <g class="ab-seal-spin"><text><textPath href="#ab-seal-path" textLength="524" lengthAdjust="spacing" data-ring="524">{{ __('site.about.seal') }}</textPath></text></g>
                        </svg>
                        <span class="ab-seal-in"></span>
                        <svg class="ab-chest" viewBox="70 10 260 352" data-chest></svg>
                    </div>
                    @if ($years)
                        <p class="ab-years" data-reveal style="--d:.4s"><strong>{{ local_digits($years) }}+</strong><span>{{ __('site.about.years') }}</span></p>
                    @endif
                </div>
            </div>

            @if ($expertise->isNotEmpty())
                <div class="ab-areas-head" data-reveal><p class="ab-label">{{ __('site.about.expertise') }}</p></div>
                <ul class="ab-areas" data-stagger>
                    @foreach ($expertise as $service)
                        <li>
                            <a href="{{ localized_route('services.show', ['slug' => $service->slug]) }}">
                                <span class="ab-icon"><x-service-icon :name="$service->icon" animated /></span>
                                <span class="ab-area-name">{{ $service->title }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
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

    @include('site.partials.appointment')

    {{-- Patient stories (consented, published reviews only): one review at a time in a featured
         card that turns by itself (site.js), beside the average rating. With no reviews yet, the
         card invites one: on Google when the review link is set, else by WhatsApp or phone. --}}
    <section class="stories" id="reviews">
        <div class="container stories-grid">
            <div class="stories-aside">
                <div class="section-head" data-reveal>
                    <p class="eyebrow"><span class="breath-dot"></span><span>{{ __('site.reviews.eyebrow') }}</span></p>
                    <h2>{{ __('site.reviews.title') }}</h2>
                    <p class="lead">{{ __('site.reviews.lead') }}</p>
                </div>
                @if ($average)
                    <div class="stories-score" data-reveal style="--d:.1s">
                        <strong>{{ local_digits(number_format($average, 1)) }}</strong>
                        <span>
                            <span class="score-stars" style="--fill:{{ round($average / 5 * 100) }}%" role="img" aria-label="{{ __('site.reviews.stars', ['count' => local_digits(number_format($average, 1))]) }}">★★★★★</span>
                            <small>{{ trans_choice('site.reviews.rated', $ratedCount, ['count' => local_digits($ratedCount)]) }}</small>
                        </span>
                    </div>
                @endif
                @if ($reviews->isNotEmpty())
                    <div class="cta-row" data-reveal style="--d:.15s">
                        <a class="btn btn-blue" href="{{ localized_route('reviews') }}"><span>{{ __('site.reviews.all') }}</span><x-ui-icon name="arrow" /></a>
                        @if ($general->google_reviews_url)
                            <a class="btn btn-ghost" href="{{ $general->google_reviews_url }}" target="_blank" rel="noopener"><x-ui-icon name="star" /><span>{{ __('site.cta.google_reviews') }}</span></a>
                        @endif
                    </div>
                @endif
            </div>

            <div @class(['stories-stage', 'is-stacked' => $reviews->count() > 1]) data-reveal style="--d:.1s">
                @if ($reviews->isNotEmpty())
                    <div class="stories-deck" data-stories role="region" aria-roledescription="carousel" aria-label="{{ __('site.reviews.carousel') }}">
                        <div class="stories-slides" aria-live="off">
                            @foreach ($reviews as $review)
                                <figure @class(['story', 'is-active' => $loop->first, 'is-long' => mb_strlen($review->body) > 240]) lang="{{ $review->locale }}" role="group" aria-roledescription="slide" aria-label="{{ __('site.reviews.slide', ['current' => local_digits($loop->iteration), 'total' => local_digits($loop->count)]) }}">
                                    @if ($review->rating)
                                        <div class="stars" role="img" aria-label="{{ __('site.reviews.stars', ['count' => local_digits($review->rating)]) }}">{{ str_repeat('★', $review->rating) }}</div>
                                    @endif
                                    <blockquote>{{ $review->body }}</blockquote>
                                    <figcaption>
                                        <span class="avatar" aria-hidden="true">{{ mb_substr($review->display_name, 0, 1) }}</span>
                                        <span><strong>{{ $review->display_name }}</strong><small>{{ __('site.reviews.source.'.$review->source->value) }}</small></span>
                                    </figcaption>
                                </figure>
                            @endforeach
                        </div>
                        @if ($reviews->count() > 1)
                            <div class="stories-nav">
                                <p class="stories-count" aria-hidden="true"><span data-current>{{ local_digits('01') }}</span> / {{ local_digits(str_pad((string) $reviews->count(), 2, '0', STR_PAD_LEFT)) }}</p>
                                <span class="stories-bar" aria-hidden="true"><i></i></span>
                                <button class="stories-btn" type="button" data-prev aria-label="{{ __('site.reviews.prev') }}"><x-ui-icon name="arrow" /></button>
                                <button class="stories-btn" type="button" data-next aria-label="{{ __('site.reviews.next') }}"><x-ui-icon name="arrow" /></button>
                            </div>
                        @endif
                    </div>
                @else
                    <div class="stories-invite">
                        <p class="stories-invite-title">{{ __('site.reviews.invite_title') }}</p>
                        @if ($general->google_reviews_url)
                            <p>{{ __('site.reviews.invite_text') }}</p>
                            <a class="btn btn-blue" href="{{ $general->google_reviews_url }}" target="_blank" rel="noopener"><x-ui-icon name="star" /><span>{{ __('site.reviews.write') }}</span></a>
                        @else
                            <p>{{ __('site.reviews.invite_feedback') }}</p>
                            @if ($general->whatsapp_number)
                                <a class="btn btn-blue" href="https://wa.me/{{ ltrim(\App\Support\BangladeshPhone::toE164($general->whatsapp_number), '+') }}" target="_blank" rel="noopener"><x-ui-icon name="whatsapp" /><span>{{ __('site.reviews.feedback_whatsapp') }}</span></a>
                            @elseif ($phones)
                                <a class="btn btn-blue" href="tel:{{ \App\Support\BangladeshPhone::toE164($phones[0]) }}"><x-ui-icon name="phone" /><span>{{ \App\Support\BangladeshPhone::format($phones[0], $locale) }}</span></a>
                            @endif
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
