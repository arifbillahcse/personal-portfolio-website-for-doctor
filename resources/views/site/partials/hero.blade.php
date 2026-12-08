@php
    use App\Support\BangladeshPhone;
    // The last word of the name is set in italic on its own line.
    $nameWords = preg_split('/\s+/u', trim((string) $doctor->name));
    $nameEnd = array_pop($nameWords);
    $nameStart = implode(' ', $nameWords);
    // Seal: the first fellowship, its full English title running round the edge (like the
    // abbreviation in the middle; Bangla script breaks apart when spaced round a small ring).
    $seal = $fellowships->first();
    $sealAbbr = $seal ? $seal->getTranslation('abbreviation', 'en') : '';
    [$sealMain, $sealSub] = preg_match('/^(.*?)\s*\((.*)\)$/u', $sealAbbr, $m) ? [$m[1], $m[2]] : [$sealAbbr, ''];
@endphp
{{-- "Editorial": the copy and three facts on paper; the portrait as a tall print on a night block
     set off behind it (the lungs drawn in the block, a vertical label down its right edge), with
     the turning fellowship seal and the live chamber card on its corners. --}}
<section class="hero" id="top">
    <div class="container hero-grid">
        <div class="hero-copy">
            <p class="eyebrow hero-eyebrow"><span class="breath-dot"></span><span>{{ $doctor->specialty }}</span></p>

            {{-- Rendered on the server and animated with CSS only: this is the
                 page's largest text, so it must paint without waiting for JS. --}}
            <h1 class="hero-title">
                <span class="pre">{{ $doctor->title_prefix }}</span>
                <span class="name">@if ($nameStart !== '')<span class="first">{{ $nameStart }}</span> @endif<em>{{ $nameEnd }}</em></span>
            </h1>

            @if ($doctor->short_bio)
                <p class="hero-lead">{{ $doctor->short_bio }}</p>
            @endif

            <div class="hero-cta">
                <a class="btn btn-green btn-lg magnetic" href="{{ localized_route('appointment') }}#serial-form">
                    <span>{{ __('site.cta.book') }}</span><x-ui-icon name="arrow" />
                </a>
                <a class="hero-call" href="tel:{{ BangladeshPhone::toE164($general->primary_phone) }}">
                    <span class="hero-call-icon" aria-hidden="true"><x-ui-icon name="phone" /></span>
                    <span><small>{{ __('site.cta.call_serial') }}</small><strong>{{ BangladeshPhone::format($general->primary_phone, $locale) }}</strong></span>
                </a>
            </div>

            @if ($heroFacts)
                <ul class="hero-facts">
                    @foreach ($heroFacts as $fact)
                        <li><strong>{{ $fact['value'] }}</strong>@if ($fact['label'] !== '')<span>{{ $fact['label'] }}</span>@endif</li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div class="hero-visual" data-hero-visual>
            <div class="hero-frame">
                <div class="hero-block" aria-hidden="true">
                    <svg class="hero-lungs" viewBox="0 0 200 180" data-lungs="big"></svg>
                    <span class="hero-rail">{{ __('site.hero.rail') }}</span>
                </div>
                <figure class="hero-portrait">
                    <img src="{{ $doctor->portraitUrl('large') }}" alt="{{ $doctor->fullName() }}" fetchpriority="high">
                </figure>
            </div>

            @if ($seal)
                <div class="seal" aria-hidden="true">
                    <svg viewBox="0 0 160 160">
                        <defs><path id="seal-path" d="M80 80m-60 0a60 60 0 1 1 120 0a60 60 0 1 1-120 0"/></defs>
                        <circle class="seal-disc" cx="80" cy="80" r="79"/>
                        <circle class="seal-ring" cx="80" cy="80" r="44"/>
                        <g class="seal-spin">
                            <text><textPath href="#seal-path" textLength="372" lengthAdjust="spacing" data-ring="372">{{ mb_strtoupper((string) $seal->getTranslation('title', 'en')) }} ·</textPath></text>
                        </g>
                    </svg>
                    <span class="seal-mark"><strong>{{ $sealMain }}</strong>@if ($sealSub)<small>{{ $sealSub }}</small>@endif</span>
                </div>
            @endif

            @if ($mainChamber && $chamberStatus)
                <a class="hero-status" href="{{ localized_route('chamber') }}">
                    <span class="status {{ $chamberStatus['open'] ? 'is-open' : '' }}" data-status><span class="status-dot"></span><span class="status-text">{{ $chamberStatus['text'] }}</span></span>
                    <strong>{{ \Illuminate\Support\Str::before($mainChamber->name, ' —') }}</strong>
                    <span class="hero-status-hours">{{ implode(' · ', $chamberHours) }}</span>
                </a>
            @endif
        </div>
    </div>

    @if ($qualifications->isNotEmpty())
        <div class="ticker">
            <ul class="ticker-track" data-ticker aria-label="{{ __('site.creds.eyebrow') }}">
                @foreach ($qualifications as $q)
                    <li><strong>{{ $q->abbreviation }}</strong><span>{{ $q->title }}</span></li>
                @endforeach
            </ul>
        </div>
    @endif
</section>
