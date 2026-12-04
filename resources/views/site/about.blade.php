@extends('layouts.site')

@section('title', __('site.nav.about'))
@section('description', (string) ($doctor->short_bio))

@section('content')
    @include('site.partials.page-hero', [
        'title' => $doctor->fullName(),
        'lead' => $doctor->specialty,
        'crumbs' => [__('site.nav.about') => null],
    ])

    <section class="page-section">
        <div class="container two-col">
            <div>
                @if ($doctor->bio)
                    <div class="prose" data-reveal>{!! \Illuminate\Support\Str::sanitizeHtml($doctor->bio) !!}</div>
                @elseif ($doctor->short_bio)
                    <p class="prose" data-reveal>{{ $doctor->short_bio }}</p>
                @endif
                @if ($doctor->registration_number)
                    <p class="muted" style="margin-top:20px">{{ __('site.about.registration', ['number' => $doctor->registration_number]) }}</p>
                @endif
            </div>
            <aside class="sidebar">
                <div class="about-portrait" data-reveal>
                    <img src="{{ $doctor->portraitUrl('large') }}" alt="{{ $doctor->fullName() }}" loading="lazy">
                </div>
                <div class="side-card dark">
                    <h2>{{ __('site.services.cta_title') }}</h2>
                    <p>{{ __('site.services.cta_text') }}</p>
                    <div class="cta-row"><a class="btn btn-green" href="{{ localized_route('appointment') }}#serial-form">{{ __('site.cta.book') }}</a></div>
                </div>
            </aside>
        </div>
    </section>

    <section class="about" aria-labelledby="career">
        <div class="container about-grid">
            <div class="about-copy">
                <div class="section-head" data-reveal>
                    <p class="eyebrow"><span class="breath-dot"></span><span>{{ __('site.creds.eyebrow') }}</span></p>
                    <h2 id="career">{{ __('site.about.title') }}</h2>
                </div>
                <ul class="chips" data-stagger>
                    @foreach ($qualifications as $q)<li>{{ $q->abbreviation }}</li>@endforeach
                </ul>
            </div>
            @include('site.partials.timeline')
        </div>
    </section>
@endsection
