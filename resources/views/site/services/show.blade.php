@extends('layouts.site')

@section('title', (string) ($service->seo_title ?: $service->title))
@section('description', (string) ($service->seo_description ?: $service->summary))

@php
    $symptoms = collect(preg_split('/\r\n|\r|\n/', (string) $service->symptoms))->map(fn ($s) => trim($s))->filter();
    $cover = $service->imageUrl('cover', 'large');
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

    <section class="page-section">
        <div class="container two-col">
            <article>
                @if ($service->reviewed_at)
                    <p class="reviewed-badge" style="margin-bottom:24px"><x-ui-icon name="check" />{{ __('site.articles.reviewed', ['name' => $doctor->fullName(), 'date' => local_digits($service->reviewed_at->locale($locale)->translatedFormat('j F Y'))]) }}</p>
                @endif
                @if ($cover)
                    <figure class="cover"><img src="{{ $cover }}" srcset="{{ $service->imageSrcset('cover') }}" sizes="(max-width: 960px) 100vw, 760px" alt="" loading="lazy"></figure>
                @endif
                @if ($service->body)
                    <div class="prose" data-reveal>{!! \Illuminate\Support\Str::sanitizeHtml($service->body) !!}</div>
                @else
                    <p class="prose muted" data-reveal>{{ __('site.services.body_pending') }}</p>
                @endif

                @if ($symptoms->isNotEmpty())
                    <h2 class="sub-heading">{{ __('site.services.symptoms') }}</h2>
                    <ul class="symptom-list" data-stagger>
                        @foreach ($symptoms as $symptom)<li>{{ $symptom }}</li>@endforeach
                    </ul>
                @endif
            </article>

            <aside class="sidebar">
                <div class="side-card dark">
                    <h2>{{ __('site.services.cta_title') }}</h2>
                    <p>{{ __('site.services.cta_text') }}</p>
                    <div class="cta-row">
                        <a class="btn btn-green" href="{{ localized_route('appointment') }}#serial-form">{{ __('site.cta.book') }}</a>
                        <a class="btn btn-blue" href="tel:{{ \App\Support\BangladeshPhone::toE164($general->primary_phone) }}">{{ __('site.cta.call') }}</a>
                    </div>
                </div>
                @if ($others->isNotEmpty())
                    <nav class="side-card" aria-label="{{ __('site.services.other') }}">
                        <h2>{{ __('site.services.other') }}</h2>
                        <div class="link-list">
                            @foreach ($others as $other)
                                <a href="{{ localized_route('services.show', ['slug' => $other->slug]) }}"><span>{{ $other->title }}</span><span aria-hidden="true">→</span></a>
                            @endforeach
                        </div>
                    </nav>
                @endif
            </aside>
        </div>
    </section>
@endsection
