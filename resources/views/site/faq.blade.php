@extends('layouts.site')

@section('title', __('site.faq.title'))
@section('description', __('site.faq.lead'))

@section('content')
    @include('site.partials.page-hero', [
        'title' => __('site.faq.title'),
        'lead' => __('site.faq.lead'),
        'crumbs' => [__('site.nav.faq') => null],
    ])
    <section class="faq page-section">
        <div class="container" style="max-width:860px">
            @include('site.partials.faq-list')
        </div>
    </section>
@endsection
