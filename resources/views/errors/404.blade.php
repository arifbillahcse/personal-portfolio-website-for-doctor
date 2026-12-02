@extends('layouts.site')

@section('title', __('site.not_found.title'))

@section('content')
    <section class="not-found">
        <div class="container">
            <p class="code" aria-hidden="true">{{ local_digits(404) }}</p>
            <h1 class="section-head" style="font-family:var(--font-display);font-weight:500;font-size:clamp(28px,4vw,44px);margin:12px 0">{{ __('site.not_found.title') }}</h1>
            <p class="lead" style="margin:0 auto 28px">{{ __('site.not_found.text') }}</p>
            <a class="btn btn-green" href="{{ localized_route('home') }}">{{ __('site.cta.back_home') }}</a>
        </div>
    </section>
@endsection
