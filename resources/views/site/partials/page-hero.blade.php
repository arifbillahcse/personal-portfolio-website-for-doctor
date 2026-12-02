{{-- Inner page header. Params: $title, $lead (optional), $crumbs (optional: [label => url]) --}}
@push('schema')
    {{ \App\Support\Seo\JsonLd::script(\App\Support\Seo\JsonLd::breadcrumbs($crumbs ?? [])) }}
@endpush
<section class="page-hero">
    <svg class="airflow" viewBox="0 0 1440 400" preserveAspectRatio="none" aria-hidden="true">
        <path d="M-60 300 C 260 220, 520 380, 860 290 S 1300 160, 1520 230"/>
        <path class="streak" pathLength="1000" d="M-60 300 C 260 220, 520 380, 860 290 S 1300 160, 1520 230"/>
    </svg>
    <div class="container">
        <ol class="breadcrumb">
            <li><a href="{{ localized_route('home') }}">{{ __('site.home') }}</a></li>
            @foreach ($crumbs ?? [] as $label => $url)
                <li>@if ($url)<a href="{{ $url }}">{{ $label }}</a>@else<span aria-current="page">{{ $label }}</span>@endif</li>
            @endforeach
        </ol>
        {{-- CSS-only entrance: the heading/lead are the LCP on inner pages. --}}
        <h1 class="page-title">{{ $title }}</h1>
        @isset($lead)
            <p class="lead page-lead">{{ $lead }}</p>
        @endisset
    </div>
</section>
