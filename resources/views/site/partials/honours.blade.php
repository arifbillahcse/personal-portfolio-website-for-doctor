{{-- Honours & recognition, on night: a framed stage with the photo of the honour in focus
     beside the roll of honours (fellowships, then awards newest first). Hovering or focusing a
     row brings its photo to the stage (site.js 10c); a click opens the lightbox. From 960px
     down the stage is hidden and the roll turns into a row of photo cards that scrolls sideways.
     Params: $withLink (bool, default true) shows the link to the gallery. --}}
@php
    $honours = \App\Support\Honours::roll($locale);
    $first = $honours[0] ?? null;
    // The last two words of the title in brass italic: "... *recognised abroad*".
    $honourWords = preg_split('/\s+/u', trim(__('site.honours.title')));
    $honourEnd = implode(' ', array_splice($honourWords, -2));
    $honourStart = implode(' ', $honourWords);
@endphp
@if ($first)
    <section class="honours" id="honours" aria-labelledby="honours-title">
        <div class="container">
            <div class="split-head">
                <div class="section-head on-dark" data-reveal>
                    <p class="eyebrow"><span class="breath-dot"></span><span>{{ __('site.honours.eyebrow') }}</span></p>
                    <h2 id="honours-title">@if ($honourStart !== ''){{ $honourStart }} @endif<em>{{ $honourEnd }}</em></h2>
                </div>
                <div class="hon-aside" data-reveal style="--d:.15s">
                    <p class="lead">{{ __('site.honours.lead') }}</p>
                    @if ($withLink ?? true)
                        <a class="hon-link" href="{{ localized_route('gallery') }}#honours-photos"><span>{{ __('site.honours.all_photos') }}</span><x-ui-icon name="arrow" /></a>
                    @endif
                </div>
            </div>

            <div class="hon-grid" data-honours data-gallery>
                <figure class="hon-stage" data-reveal>
                    <button type="button" class="hon-stage-open" data-honours-open aria-label="{{ __('site.honours.enlarge') }}">
                        <img class="hon-stage-bg" src="{{ $first['src'] }}" alt="" data-honours-bg>
                        <img class="hon-stage-img" src="{{ $first['src'] }}" srcset="{{ $first['srcset'] }}" sizes="(max-width: 1200px) 50vw, 600px" width="{{ $first['width'] }}" height="{{ $first['height'] }}" alt="{{ $first['caption'] }}" loading="lazy" decoding="async" data-honours-img>
                    </button>
                    <figcaption class="hon-stage-cap">
                        <span class="hon-stage-mark" data-honours-mark>{{ $first['mark'] }}</span>
                        <span class="hon-stage-text"><strong data-honours-title>{{ $first['title'] }}</strong><small data-honours-note>{{ $first['note'] }}</small></span>
                    </figcaption>
                </figure>

                <ol class="hon-roll" data-stagger>
                    @foreach ($honours as $honour)
                        <li>
                            <a @class(['hon-row', 'is-active' => $loop->first]) href="{{ $honour['full'] }}"
                               data-full="{{ $honour['full'] }}" data-caption="{{ $honour['caption'] }}"
                               data-src="{{ $honour['src'] }}" data-srcset="{{ $honour['srcset'] }}"
                               data-mark="{{ $honour['mark'] }}" data-title="{{ $honour['title'] }}" data-note="{{ $honour['note'] }}">
                                <span class="hon-thumb"><img src="{{ $honour['src'] }}" width="{{ $honour['width'] }}" height="{{ $honour['height'] }}" alt="" loading="lazy" decoding="async" @class(['is-portrait' => $honour['portrait']])></span>
                                <span class="hon-mark">{{ $honour['mark'] }}</span>
                                <span class="hon-copy"><strong>{{ $honour['title'] }}</strong><small>{{ $honour['note'] }}</small></span>
                            </a>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </section>
    @include('site.partials.lightbox')
@endif
