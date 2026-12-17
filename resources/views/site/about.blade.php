@extends('layouts.site')

@section('title', __('site.nav.about'))
@section('description', (string) ($doctor->short_bio))

@section('content')
    @include('site.partials.page-hero', [
        'title' => $doctor->fullName(),
        'lead' => $doctor->specialty,
        'crumbs' => [__('site.nav.about') => null],
        'variant' => 'portrait',
    ])

    {{-- Profile: framed portrait on the left; heading, bio and a name-plate sign-off on the right --}}
    <section class="profile page-section">
        <div class="container profile-grid">
            <figure class="profile-figure" data-reveal>
                <div class="profile-arch">
                    <img src="{{ $doctor->portraitUrl('large') }}" alt="{{ $doctor->fullName() }}" loading="lazy">
                </div>
            </figure>

            <div class="profile-body">
                <div class="section-head" data-reveal>
                    <p class="eyebrow"><span class="breath-dot"></span><span>{{ __('site.about.eyebrow') }}</span></p>
                    <h2>{{ __('site.about.title') }}</h2>
                </div>

                @if ($doctor->bio)
                    <div class="prose profile-bio" data-reveal style="--d:.1s">{!! \Illuminate\Support\Str::sanitizeHtml($doctor->bio) !!}</div>
                @elseif ($doctor->short_bio)
                    <div class="prose profile-bio" data-reveal style="--d:.1s"><p>{{ $doctor->short_bio }}</p></div>
                @endif

                <div class="profile-sign" data-reveal style="--d:.18s">
                    <p class="profile-name">{{ $doctor->fullName() }}</p>
                    @if ($qualifications->isNotEmpty())
                        <p class="profile-creds">{{ $qualifications->map(fn ($q) => $q->abbreviation)->implode(' · ') }}</p>
                    @endif
                    @if ($doctor->registration_number)
                        <p class="profile-reg">{{ __('site.about.registration', ['number' => $doctor->registration_number]) }}</p>
                    @endif
                </div>

                <div class="cta-row" data-reveal style="--d:.24s">
                    <a class="btn btn-green magnetic" href="{{ localized_route('appointment') }}#serial-form">{{ __('site.cta.book') }}</a>
                    @if ($phones)
                        <a class="btn btn-ghost" href="tel:{{ \App\Support\BangladeshPhone::toE164($phones[0]) }}"><x-ui-icon name="phone" /><span>{{ \App\Support\BangladeshPhone::format($phones[0], $locale) }}</span></a>
                    @endif
                </div>
            </div>
        </div>
    </section>

    @include('site.partials.honours')

    <section class="about" aria-labelledby="career">
        <div class="container">
            <div class="about-intro">
                <div class="section-head" data-reveal>
                    <p class="eyebrow"><span class="breath-dot"></span><span>{{ __('site.about.career') }}</span></p>
                    <h2 id="career">{{ __('site.creds.title') }}</h2>
                </div>
            </div>
            @include('site.partials.timeline')
        </div>
    </section>
@endsection
