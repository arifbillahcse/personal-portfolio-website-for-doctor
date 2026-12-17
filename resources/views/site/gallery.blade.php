@extends('layouts.site')

@section('title', __('site.gallery.title'))
@section('description', __('site.gallery.lead'))

@section('content')
    @include('site.partials.page-hero', [
        'title' => __('site.gallery.title'),
        'lead' => __('site.gallery.lead'),
        'crumbs' => [__('site.nav.gallery') => null],
        'variant' => 'album',
        'honours' => \App\Support\Honours::roll($locale),
    ])

    {{-- The honours photos first (always there), then the photos uploaded in the admin. --}}
    @php
        $honours = \App\Support\Honours::all($locale);
    @endphp
    <section class="page-section alt">
        <div class="container">
            <div class="gallery-group" id="honours-photos">
                <h2 class="gallery-head" data-reveal>{{ __('site.honours.eyebrow') }}</h2>
                <ul class="gallery-grid" data-gallery>
                    @foreach ($honours as $honour)
                        <li data-reveal style="--d:{{ min($loop->index, 8) * 0.05 }}s">
                            <button type="button" class="gallery-item" data-full="{{ $honour['full'] }}" data-caption="{{ $honour['caption'] }}" aria-label="{{ __('site.gallery.open', ['caption' => $honour['caption']]) }}">
                                <img src="{{ $honour['src'] }}" srcset="{{ $honour['srcset'] }}" sizes="(max-width: 720px) 100vw, (max-width: 960px) 50vw, 33vw" width="{{ $honour['width'] }}" height="{{ $honour['height'] }}" alt="{{ $honour['caption'] }}" loading="lazy" decoding="async">
                            </button>
                            <p class="gallery-caption">@if ($honour['mark'])<b>{{ $honour['mark'] }}</b> @endif{{ $honour['caption'] }}</p>
                        </li>
                    @endforeach
                </ul>
            </div>

            @if ($items->isNotEmpty())
                <div class="gallery-group">
                    <h2 class="gallery-head" data-reveal>{{ __('site.gallery.more') }}</h2>
                    <ul class="gallery-grid" data-gallery>
                        @foreach ($items as $item)
                            @php
                                $caption = (string) $item->caption;
                                $label = $caption !== '' ? $caption : __('site.gallery.photo', ['n' => local_digits($loop->iteration)]);
                                $srcset = $item->imageSrcset('image');
                            @endphp
                            <li data-reveal style="--d:{{ min($loop->index, 8) * 0.05 }}s">
                                <button type="button" class="gallery-item" data-full="{{ $item->imageUrl('image', 'large') }}" data-caption="{{ $caption }}" aria-label="{{ __('site.gallery.open', ['caption' => $label]) }}">
                                    <img src="{{ $item->imageUrl('image', 'card') }}" @if ($srcset) srcset="{{ $srcset }}" sizes="(max-width: 720px) 100vw, (max-width: 960px) 50vw, 33vw" @endif alt="{{ $caption }}" loading="lazy">
                                </button>
                                @if ($caption !== '' || $item->taken_at)
                                    <p class="gallery-caption">{{ $caption }}@if ($item->taken_at)<span>{{ local_digits($item->taken_at->locale($locale)->translatedFormat('F Y')) }}</span>@endif</p>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </section>

    @include('site.partials.lightbox')
@endsection
