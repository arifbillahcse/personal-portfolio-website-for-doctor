@extends('layouts.site')

@section('title', __('site.faq.title'))
@section('description', __('site.faq.lead'))

@if ($faqs->isNotEmpty())
    @push('schema')
        {{ \App\Support\Seo\JsonLd::script(\App\Support\Seo\JsonLd::faq($faqs)) }}
    @endpush
@endif

@section('content')
    @include('site.partials.page-hero', [
        'title' => __('site.faq.title'),
        'lead' => __('site.faq.lead'),
        'crumbs' => [__('site.nav.faq') => null],
        'variant' => 'air',
    ])
    <section class="faq page-section">
        <div class="container" style="max-width:860px">
            @include('site.partials.faq-list')
        </div>
    </section>
@endsection
