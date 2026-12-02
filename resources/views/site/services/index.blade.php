@extends('layouts.site')

@section('title', __('site.services.title'))
@section('description', __('site.services.lead'))

@section('content')
    @include('site.partials.page-hero', [
        'title' => __('site.services.title'),
        'lead' => __('site.services.lead'),
        'crumbs' => [__('site.nav.services') => null],
    ])
    <section class="services page-section">
        <svg class="big-tree" viewBox="0 0 200 180" data-lungs="big" aria-hidden="true"></svg>
        <div class="container">
            @include('site.partials.services-grid', ['headingTag' => 'h2'])
        </div>
    </section>
    @include('site.partials.appointment')
@endsection
