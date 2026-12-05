{{-- Inner page banner: a night panel with a curved corner and breathing rings, the title with its
     last word in brass, live chamber status and a call link, and an arch that steps down onto the page.
     Params: $title, $lead (optional), $crumbs (optional: [label => url]), $icon (optional service icon name) --}}
@push('schema')
    {{ \App\Support\Seo\JsonLd::script(\App\Support\Seo\JsonLd::breadcrumbs($crumbs ?? [])) }}
@endpush
@php
    $words = preg_split('/\s+/u', trim((string) $title)) ?: [];
    $accent = count($words) > 1 ? array_pop($words) : null;
    $titleHead = implode(' ', $words);
    $sealText = mb_strtoupper((string) $doctor->specialty);
@endphp
<section class="page-hero">
    <div class="ph-bg" aria-hidden="true">
        <div class="container"><div class="ph-rings"><span></span><span></span><span></span></div></div>
    </div>
    <div class="container page-hero-grid">
        <div class="page-hero-copy">
            <ol class="breadcrumb">
                <li><a href="{{ localized_route('home') }}">{{ __('site.home') }}</a></li>
                @foreach ($crumbs ?? [] as $label => $url)
                    <li>@if ($url)<a href="{{ $url }}">{{ $label }}</a>@else<span aria-current="page">{{ $label }}</span>@endif</li>
                @endforeach
            </ol>
            {{-- CSS-only entrance: the heading/lead are the LCP on inner pages. --}}
            <h1 class="page-title">{{ $titleHead }}@if ($accent) <em>{{ $accent }}</em>@endif</h1>
            @isset($lead)
                <p class="lead page-lead">{{ $lead }}</p>
            @endisset
            @if ($chamberStatus || $phones)
                <div class="ph-meta">
                    @if ($chamberStatus)
                        <span class="status status-dark {{ $chamberStatus['open'] ? 'is-open' : '' }}" data-status><span class="status-dot"></span><span class="status-text">{{ $chamberStatus['text'] }}</span></span>
                    @endif
                    @if ($phones)
                        <a class="ph-call" href="tel:{{ \App\Support\BangladeshPhone::toE164($phones[0]) }}">
                            <span class="ph-call-icon"><x-ui-icon name="phone" /></span>
                            <span><small>{{ __('site.cta.call_serial') }}</small><strong>{{ \App\Support\BangladeshPhone::format($phones[0], $locale) }}</strong></span>
                        </a>
                    @endif
                </div>
            @endif
        </div>
        <div class="page-hero-art" aria-hidden="true">
            <div class="ph-arch">
                @if (! empty($icon))
                    <span class="ph-icon"><x-service-icon :name="$icon" /></span>
                @else
                    <svg viewBox="0 0 200 180" data-lungs="card"></svg>
                @endif
            </div>
            <div class="ph-seal">
                <svg viewBox="0 0 160 160">
                    <defs><path id="ph-seal-path" d="M80 80m-60 0a60 60 0 1 1 120 0a60 60 0 1 1-120 0"/></defs>
                    <circle class="seal-disc" cx="80" cy="80" r="79"/>
                    <circle class="seal-ring" cx="80" cy="80" r="44"/>
                    <g class="seal-spin">
                        <text><textPath href="#ph-seal-path" textLength="372" lengthAdjust="spacing">{{ $sealText }} ·</textPath></text>
                    </g>
                </svg>
                <span class="ph-seal-mark"><x-ui-icon name="lungs" /></span>
            </div>
        </div>
    </div>
</section>
