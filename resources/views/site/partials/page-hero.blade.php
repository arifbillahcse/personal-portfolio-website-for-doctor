{{-- Inner page header. Params: $title, $lead (optional), $crumbs (optional: [label => url]) --}}
@push('schema')
    {{ \App\Support\Seo\JsonLd::script(\App\Support\Seo\JsonLd::breadcrumbs($crumbs ?? [])) }}
@endpush
<section class="page-hero">
    <div class="container page-hero-grid">
        <div class="page-hero-copy">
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
        <div class="page-hero-art" aria-hidden="true">
            <svg viewBox="0 0 200 180" data-lungs="card"></svg>
        </div>
    </div>
</section>
