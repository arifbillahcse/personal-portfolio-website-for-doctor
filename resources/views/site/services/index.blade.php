@extends('layouts.site')

@section('title', __('site.services.title'))
@section('description', __('site.services.lead'))

@section('content')
    @include('site.partials.page-hero', [
        'title' => __('site.services.title'),
        'lead' => __('site.services.lead'),
        'crumbs' => [__('site.nav.services') => null],
        'variant' => 'xray',
    ])
    @include('site.partials.symptom-index')
    <section class="services">
        @include('site.partials.services-grid', ['headingTag' => 'h2'])
    </section>
    @include('site.partials.appointment')
@endsection
