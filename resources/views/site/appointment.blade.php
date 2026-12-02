@extends('layouts.site')

@section('title', __('site.appointment.title'))
@section('description', __('site.appointment.lead'))

@section('content')
    @include('site.partials.page-hero', [
        'title' => __('site.appointment.title'),
        'lead' => implode(' · ', $chamberHours),
        'crumbs' => [__('site.appointment.eyebrow') => null],
    ])
    @include('site.partials.appointment')
@endsection
