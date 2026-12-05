@extends('layouts.site')

@section('title', (string) ($service->seo_title ?: $service->title))
@section('description', (string) ($service->seo_description ?: $service->summary))

@php
    $symptoms = collect(preg_split('/\r\n|\r|\n/', (string) $service->symptoms))->map(fn ($s) => trim($s))->filter();
    $cover = $service->imageUrl('cover', 'large');
    $body = \App\Support\ServiceBody::split($service->body);
    $num = fn (int $n) => local_digits(str_pad((string) $n, 2, '0', STR_PAD_LEFT));
@endphp

@push('schema')
    {{ \App\Support\Seo\JsonLd::script(\App\Support\Seo\JsonLd::service($service)) }}
@endpush

@section('content')
    @include('site.partials.page-hero', [
        'title' => $service->title,
        'lead' => $service->summary,
        'icon' => $service->icon,
        'crumbs' => [__('site.nav.services') => localized_route('services.index'), $service->title => null],
    ])

    {{-- 1. Overview: a label on the left, the opening paragraph as a large standfirst on the right,
         then the symptoms as a night panel with the booking buttons --}}
    <section class="svc-overview page-section">
        <div class="container">
            <div class="svc-lede">
                <div class="svc-lede-side" data-reveal>
                    <p class="eyebrow"><span class="breath-dot"></span><span>{{ __('site.services.overview') }}</span></p>
                    <nav class="svc-toc" aria-label="{{ __('site.services.on_page') }}">
                        <p>{{ __('site.services.on_page') }}</p>
                        <a href="#symptoms"><span>{{ $symptoms->isNotEmpty() ? __('site.services.symptoms') : __('site.services.cta_title') }}</span><x-ui-icon name="arrow" /></a>
                        @if ($body['sections'] !== [])
                            <a href="#care"><span>{{ __('site.services.care_eyebrow') }}</span><x-ui-icon name="arrow" /></a>
                        @endif
                        @if ($others->isNotEmpty())
                            <a href="#more"><span>{{ __('site.services.other') }}</span><x-ui-icon name="arrow" /></a>
                        @endif
                    </nav>
                    @if ($service->reviewed_at)
                        <p class="reviewed-badge"><x-ui-icon name="check" />{{ __('site.articles.reviewed', ['name' => $doctor->fullName(), 'date' => local_digits($service->reviewed_at->locale($locale)->translatedFormat('j F Y'))]) }}</p>
                    @endif
                </div>
                <div data-reveal style="--d:.1s">
                    @if ($body['intro'] !== '')
                        <div class="prose svc-standfirst">{!! $body['intro'] !!}</div>
                    @elseif ($body['sections'] === [])
                        <p class="prose muted">{{ __('site.services.body_pending') }}</p>
                    @endif
                    @if ($cover)
                        <figure class="cover"><img src="{{ $cover }}" srcset="{{ $service->imageSrcset('cover') }}" sizes="(max-width: 960px) 100vw, 760px" alt="" loading="lazy"></figure>
                    @endif
                </div>
            </div>

            <div class="svc-signs" id="symptoms" data-reveal>
                <div class="svc-signs-head">
                    <span class="svc-signs-icon" aria-hidden="true"><x-service-icon :name="$service->icon" /></span>
                    @if ($symptoms->isNotEmpty())
                        <h2>{{ __('site.services.symptoms') }}</h2>
                        <p>{{ __('site.services.signs_cta') }}</p>
                    @else
                        <h2>{{ __('site.services.cta_title') }}</h2>
                        <p>{{ __('site.services.cta_text') }}</p>
                    @endif
                    <div class="cta-row">
                        <a class="btn btn-green magnetic" href="{{ localized_route('appointment') }}#serial-form">{{ __('site.cta.book') }}</a>
                        @if ($general->primary_phone)
                            <a class="btn btn-ghost" href="tel:{{ \App\Support\BangladeshPhone::toE164($general->primary_phone) }}"><x-ui-icon name="phone" /><span>{{ \App\Support\BangladeshPhone::format($general->primary_phone, $locale) }}</span></a>
                        @endif
                    </div>
                </div>
                @if ($symptoms->isNotEmpty())
                    <ol class="svc-signs-list">
                        @foreach ($symptoms as $symptom)
                            <li><span class="n" aria-hidden="true">{{ $num($loop->iteration) }}</span><span>{{ $symptom }}</span></li>
                        @endforeach
                    </ol>
                @endif
            </div>
        </div>
    </section>

    {{-- 2. Care: each <h2> section of the body as a numbered chapter, then the urgent-help notice --}}
    @if ($body['sections'] !== [])
        <section class="svc-care" id="care">
            <div class="container">
                <div class="section-head" data-reveal>
                    <p class="eyebrow"><span class="breath-dot"></span><span>{{ __('site.services.care_eyebrow') }}</span></p>
                    <h2>{{ __('site.services.care_title') }}</h2>
                </div>
                <div class="svc-chapters" data-stagger>
                    @foreach ($body['sections'] as $section)
                        <article class="svc-chapter">
                            <span class="svc-chapter-n" aria-hidden="true">{{ $num($loop->iteration) }}</span>
                            <h3>{{ $section['title'] }}</h3>
                            <div class="svc-chapter-body">{!! $section['html'] !!}</div>
                        </article>
                    @endforeach
                </div>
                @if ($body['notice'])
                    <p class="svc-notice" data-reveal><x-ui-icon name="warning" /><span>{!! $body['notice'] !!}</span></p>
                @endif
            </div>
        </section>
    @endif

    {{-- 3. Other conditions as an icon grid --}}
    @if ($others->isNotEmpty())
        <section class="svc-more page-section" id="more">
            <div class="container">
                <div class="split-head">
                    <div class="section-head" data-reveal>
                        <p class="eyebrow"><span class="breath-dot"></span><span>{{ __('site.services.eyebrow') }}</span></p>
                        <h2>{{ __('site.services.other') }}</h2>
                    </div>
                    <a class="btn btn-ghost" href="{{ localized_route('services.index') }}" data-reveal style="--d:.1s">{{ __('site.cta.all_services') }}</a>
                </div>
                <ul class="svc-tiles" data-stagger>
                    @foreach ($others as $other)
                        <li>
                            <a class="svc-tile" href="{{ localized_route('services.show', ['slug' => $other->slug]) }}">
                                <span class="svc-tile-icon" aria-hidden="true"><x-service-icon :name="$other->icon" /></span>
                                <span class="svc-tile-text">
                                    <span class="svc-tile-title">{{ $other->title }}</span>
                                    <span class="svc-tile-sum">{{ $other->summary }}</span>
                                </span>
                                <span class="svc-tile-go" aria-hidden="true"><x-ui-icon name="arrow" /></span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif
@endsection
