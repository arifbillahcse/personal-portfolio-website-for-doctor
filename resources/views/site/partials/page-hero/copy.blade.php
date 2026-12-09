{{-- The banner's words: breadcrumb, the title with its last word in brass, the lead, live chamber status
     and a call link. $reveal: each title word in its own clipped box, so it can rise into place (portrait).
     $light: the banner is sand, not night. --}}
@php
    $words = preg_split('/\s+/u', trim((string) $title)) ?: [];
    $accent = count($words) > 1 ? array_pop($words) : null;
@endphp
<div class="page-hero-copy">
    <ol class="breadcrumb">
        <li><a href="{{ localized_route('home') }}">{{ __('site.home') }}</a></li>
        @foreach ($crumbs ?? [] as $label => $url)
            <li>@if ($url)<a href="{{ $url }}">{{ $label }}</a>@else<span aria-current="page">{{ $label }}</span>@endif</li>
        @endforeach
    </ol>
    {{-- CSS-only entrance: the heading/lead are the LCP on inner pages. --}}
    @if (! empty($reveal))
        <h1 class="page-title is-words">@foreach ($words as $i => $word)<span class="w"><span style="--wi:{{ $i }}">{{ $word }}</span></span> @endforeach @if ($accent)<span class="w"><em style="--wi:{{ count($words) }}">{{ $accent }}</em></span>@endif</h1>
    @else
        <h1 class="page-title">{{ implode(' ', $words) }}@if ($accent) <em>{{ $accent }}</em>@endif</h1>
    @endif
    @isset($lead)
        <p class="lead page-lead">{{ $lead }}</p>
    @endisset
    @if ($chamberStatus || $phones)
        <div class="ph-meta">
            @if ($chamberStatus)
                <span class="status {{ ! empty($light) ? 'status-light' : 'status-dark' }} {{ $chamberStatus['open'] ? 'is-open' : '' }}" data-status><span class="status-dot"></span><span class="status-text">{{ $chamberStatus['text'] }}</span></span>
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
