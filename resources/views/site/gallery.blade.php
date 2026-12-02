@extends('layouts.site')

@section('title', __('site.gallery.title'))
@section('description', __('site.gallery.lead'))

@if ($items->isEmpty())
    @section('noindex', '1')
@endif

@section('content')
    @include('site.partials.page-hero', [
        'title' => __('site.gallery.title'),
        'lead' => __('site.gallery.lead'),
        'crumbs' => [__('site.nav.gallery') => null],
    ])

    <section class="page-section alt">
        <div class="container">
            @if ($items->isNotEmpty())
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
            @else
                <p class="empty-state">{{ __('site.gallery.empty') }}</p>
            @endif
        </div>
    </section>

    @if ($items->isNotEmpty())
        <dialog class="lightbox" data-lightbox aria-label="{{ __('site.gallery.title') }}" data-counter="{{ __('site.gallery.counter') }}">
            <figure>
                <img alt="" data-lightbox-img>
                <figcaption data-lightbox-caption></figcaption>
            </figure>
            <p class="lightbox-counter" data-lightbox-counter aria-live="polite"></p>
            <button type="button" class="lb-btn lb-close" data-lightbox-close aria-label="{{ __('site.gallery.close') }}">×</button>
            <button type="button" class="lb-btn lb-prev" data-lightbox-prev aria-label="{{ __('site.gallery.prev') }}">‹</button>
            <button type="button" class="lb-btn lb-next" data-lightbox-next aria-label="{{ __('site.gallery.next') }}">›</button>
        </dialog>
    @endif
@endsection
