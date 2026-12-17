{{-- Gallery banner: three of the honours photos dealt out as prints (taped, tilted, floating slowly) with
     a chip counting every photo on the page. Params: $honours (Honours::roll()). --}}
@php
    $prints = array_slice($honours ?? [], 0, 3);
    $total = count(\App\Support\Honours::all($locale)) + \App\Models\GalleryItem::published()->count();
@endphp
<section class="page-hero phx phx-album" data-motion>
    <div class="ph-bg" aria-hidden="true"></div>
    <div class="container phx-grid">
        @include('site.partials.page-hero.copy')
        @if ($prints)
            <div class="phx-album-art" aria-hidden="true">
                @foreach ($prints as $i => $print)
                    <figure class="phx-print p{{ $i + 1 }}">
                        <img src="{{ $print['src'] }}" alt="" width="{{ $print['width'] }}" height="{{ $print['height'] }}" @if ($i === 0) fetchpriority="high" @else loading="lazy" @endif decoding="async">
                        <figcaption><b>{{ $print['mark'] }}</b><span>{{ $print['title'] }}</span></figcaption>
                    </figure>
                @endforeach
                <span class="phx-album-count"><x-ui-icon name="camera" />{{ __('site.gallery.count', ['n' => local_digits($total)]) }}</span>
            </div>
        @endif
    </div>
</section>
