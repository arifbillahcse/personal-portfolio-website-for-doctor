@extends('layouts.site')

@section('title', __('site.chamber.title'))
@section('description', (string) ($mainChamber ? $mainChamber->name.' — '.$mainChamber->address : null))

@section('content')
    @include('site.partials.page-hero', [
        'title' => __('site.chamber.title'),
        'lead' => implode(' · ', $chamberHours),
        'crumbs' => [__('site.nav.chamber') => null],
        'variant' => 'photo',
    ])
    @foreach ($chambers as $chamber)
        <section class="chamber">
            <div class="container">@include('site.partials.chamber-card', ['chamber' => $chamber, 'headingTag' => 'h2'])</div>
        </section>
    @endforeach
    @if ($faqs->isNotEmpty())
        <section class="faq">
            <div class="container faq-grid">
                <div class="section-head" data-reveal>
                    <p class="eyebrow"><span class="breath-dot"></span><span>{{ __('site.faq.eyebrow') }}</span></p>
                    <h2>{{ __('site.faq.title') }}</h2>
                </div>
                @include('site.partials.faq-list')
            </div>
        </section>
    @endif
@endsection
