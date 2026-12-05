{{-- Homepage gallery preview: five photos in a mosaic (an arch, a wide frame, a tall frame with a
     curved corner and two small frames) with a turning seal where they meet.
     Uses the first published photos from Admin → Gallery. Until there are five, a soft placeholder
     image (public/assets/img/gallery-placeholder.webp) fills the remaining frames, so the section
     always looks complete. Params: $moments --}}
@php
    $placeholder = ['src' => asset('assets/img/gallery-placeholder.webp'), 'srcset' => null, 'caption' => '', 'placeholder' => true];
    $tiles = collect(range(0, 4))->map(fn (int $i) => isset($moments[$i])
        ? ['src' => $moments[$i]->imageUrl('image', 'card'), 'srcset' => $moments[$i]->imageSrcset('image'), 'caption' => (string) $moments[$i]->caption, 'placeholder' => false]
        : $placeholder);
    $sealText = mb_strtoupper(__('site.moments.seal'));
@endphp
<section class="moments" id="moments">
    <div class="container">
        <div class="split-head">
            <div class="section-head on-dark" data-reveal>
                <p class="eyebrow"><span class="breath-dot"></span><span>{{ __('site.moments.eyebrow') }}</span></p>
                <h2>{{ __('site.moments.title') }}</h2>
            </div>
            <div class="moments-side on-dark" data-reveal style="--d:.15s">
                <p class="lead">{{ __('site.moments.lead') }}</p>
                @if ($moments->isNotEmpty())
                    <a class="btn btn-ghost" href="{{ localized_route('gallery') }}"><span>{{ __('site.moments.view_all') }}</span><x-ui-icon name="arrow" /></a>
                @endif
            </div>
        </div>

        <div class="moments-grid">
            <ul class="moments-tiles" data-stagger>
                @foreach ($tiles as $tile)
                    <li @class(['m-tile', 'is-placeholder' => $tile['placeholder']])>
                        <img src="{{ $tile['src'] }}" @if ($tile['srcset']) srcset="{{ $tile['srcset'] }}" sizes="(max-width: 720px) 50vw, 40vw" @endif alt="{{ $tile['caption'] }}" loading="lazy" decoding="async">
                        <span class="m-meta">
                            <span class="m-num" aria-hidden="true">{{ local_digits(str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT)) }}</span>
                            @if ($tile['caption'] !== '')<span class="m-cap">{{ $tile['caption'] }}</span>@endif
                        </span>
                    </li>
                @endforeach
            </ul>
            <div class="m-seal" aria-hidden="true">
                <svg viewBox="0 0 160 160">
                    <defs><path id="m-seal-path" d="M80 80m-60 0a60 60 0 1 1 120 0a60 60 0 1 1-120 0"/></defs>
                    <circle class="seal-disc" cx="80" cy="80" r="79"/>
                    <circle class="seal-ring" cx="80" cy="80" r="44"/>
                    <g class="seal-spin">
                        <text><textPath href="#m-seal-path" textLength="372" lengthAdjust="spacing">{{ $sealText }} ·</textPath></text>
                    </g>
                </svg>
                <span class="m-seal-mark"><x-ui-icon name="lungs" /></span>
            </div>
        </div>
    </div>
</section>
