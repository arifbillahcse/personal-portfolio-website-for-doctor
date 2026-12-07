{{-- Homepage gallery preview: five photos as a row of arched windows (a colonnade). One is open
     wide with its number and caption; the others are narrow slices with the caption running up
     the side. Hover, focus or tap opens another; while nobody interacts, a brass timer line moves
     on to the next. On phones the windows stack as an accordion.
     Uses the first published photos from Admin → Gallery. Until there are five, a soft placeholder
     image (public/assets/img/gallery-placeholder.webp) fills the remaining windows, so the section
     always looks complete. Params: $moments --}}
@php
    $placeholder = ['src' => asset('assets/img/gallery-placeholder.webp'), 'srcset' => null, 'caption' => '', 'placeholder' => true];
    $tiles = collect(range(0, 4))->map(fn (int $i) => isset($moments[$i])
        ? ['src' => $moments[$i]->imageUrl('image', 'card'), 'srcset' => $moments[$i]->imageSrcset('image'), 'caption' => (string) $moments[$i]->caption, 'placeholder' => false]
        : $placeholder);
    $sealText = mb_strtoupper(__('site.moments.seal'));
    $total = local_digits(str_pad((string) $tiles->count(), 2, '0', STR_PAD_LEFT));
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
                <a class="btn btn-ghost" href="{{ localized_route('gallery') }}"><span>{{ __('site.moments.view_all') }}</span><x-ui-icon name="arrow" /></a>
            </div>
        </div>

        <div class="mo-stage" data-moments>
            <ul class="mo-row" data-stagger>
                @foreach ($tiles as $tile)
                    @php $num = local_digits(str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT)); @endphp
                    <li @class(['mo-item', 'is-active' => $loop->first, 'is-placeholder' => $tile['placeholder']])>
                        <button type="button" class="mo-panel" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">
                            <img src="{{ $tile['src'] }}" @if ($tile['srcset']) srcset="{{ $tile['srcset'] }}" sizes="(max-width: 720px) 100vw, 60vw" @endif alt="" loading="lazy" decoding="async">
                            <span class="mo-side" aria-hidden="true">
                                <span class="mo-vcap">{{ $tile['caption'] }}</span>
                                <span class="mo-snum">{{ $num }}</span>
                            </span>
                            <span class="mo-text">
                                <span class="mo-num" aria-hidden="true">{{ $num }}<small> / {{ $total }}</small></span>
                                <span class="mo-cap">{{ $tile['caption'] !== '' ? $tile['caption'] : __('site.moments.photo', ['n' => local_digits($loop->iteration)]) }}</span>
                            </span>
                            <span class="mo-timer" aria-hidden="true"></span>
                        </button>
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
