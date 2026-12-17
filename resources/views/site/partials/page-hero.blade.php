{{-- Inner page banner. Without a variant: a night panel with a curved corner and breathing rings, and an
     arch that steps down onto the page. A variant swaps the picture beside the words (page-hero/*.blade.php):
       portrait  About: big title rising word by word, the About photo in an arch, a turning seal, credentials band
       xray      Services: the chest on an X-ray lightbox, a scan line reading it
       photo     Chamber: the consultation photo, slowly drifting, with glass chips for the chamber and its room
       album     Gallery: three honours photos dealt out as prints, gently floating, with a photo count
       air       FAQ: air streaming down the trachea into the bronchial tree (canvas)
       breath    Health tips: a breathing guide and a breathing curve running along the foot
     Params: $title, $lead (optional), $crumbs (optional: [label => url]), $icon (optional service icon name),
             $variant (optional, one of the above) --}}
@push('schema')
    {{ \App\Support\Seo\JsonLd::script(\App\Support\Seo\JsonLd::breadcrumbs($crumbs ?? [])) }}
@endpush
@if (in_array($variant ?? null, ['portrait', 'xray', 'photo', 'album', 'air', 'breath'], true))
    @include('site.partials.page-hero.'.$variant)
@else
    @php($sealText = mb_strtoupper((string) $doctor->specialty))
    <section class="page-hero">
        <div class="ph-bg" aria-hidden="true">
            <div class="container"><div class="ph-rings"><span></span><span></span><span></span></div></div>
        </div>
        <div class="container page-hero-grid">
            @include('site.partials.page-hero.copy')
            <div class="page-hero-art" aria-hidden="true">
                <div class="ph-arch">
                    @if (! empty($icon))
                        <span class="ph-icon"><x-service-icon :name="$icon" /></span>
                    @else
                        <svg viewBox="0 0 200 180" data-lungs="card"></svg>
                    @endif
                </div>
                <div class="ph-seal">
                    <svg viewBox="0 0 160 160">
                        <defs><path id="ph-seal-path" d="M80 80m-60 0a60 60 0 1 1 120 0a60 60 0 1 1-120 0"/></defs>
                        <circle class="seal-disc" cx="80" cy="80" r="79"/>
                        <circle class="seal-ring" cx="80" cy="80" r="44"/>
                        <g class="seal-spin">
                            <text><textPath href="#ph-seal-path" textLength="372" lengthAdjust="spacing">{{ $sealText }} ·</textPath></text>
                        </g>
                    </svg>
                    <span class="ph-seal-mark"><x-ui-icon name="lungs" /></span>
                </div>
            </div>
        </div>
    </section>
@endif
