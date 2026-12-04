@extends('layouts.site')

@section('title', __('site.appointment.title'))
@section('description', __('site.appointment.lead'))

@push('schema')
    {{ \App\Support\Seo\JsonLd::script(\App\Support\Seo\JsonLd::breadcrumbs([__('site.appointment.eyebrow') => null])) }}
@endpush

{{-- No page header here: "Book appointment" should land straight on the form. --}}
@section('content')
    @include('site.partials.appointment', ['asPage' => true])
@endsection
