@php
    use App\Support\BangladeshPhone;
    // The last word of the name is set in italic on its own line.
    $nameWords = preg_split('/\s+/u', trim((string) $doctor->name));
    $nameEnd = array_pop($nameWords);
    $nameStart = implode(' ', $nameWords);
    // Seal: the first fellowship, its full title running round the edge.
    $seal = $fellowships->first();
    $sealAbbr = $seal ? $seal->getTranslation('abbreviation', 'en') : '';
    [$sealMain, $sealSub] = preg_match('/^(.*?)\s*\((.*)\)$/u', $sealAbbr, $m) ? [$m[1], $m[2]] : [$sealAbbr, ''];
@endphp
<section class="hero" id="top">
    <div class="hero-panel" aria-hidden="true">
        <svg class="hero-lungs" viewBox="0 0 200 180" data-lungs="big"></svg>
    </div>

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
        </div>

        <div class="hero-visual" data-hero-visual>
            <div class="arch-outline" aria-hidden="true"></div>
            <figure class="arch">
                <img src="{{ $doctor->portraitUrl('large') }}" alt="{{ $doctor->fullName() }}" fetchpriority="high">
            </figure>

            @if ($seal)
                <div class="seal" aria-hidden="true">
                    <svg viewBox="0 0 160 160">
                        <defs><path id="seal-path" d="M80 80m-60 0a60 60 0 1 1 120 0a60 60 0 1 1-120 0"/></defs>
                        <circle class="seal-disc" cx="80" cy="80" r="79"/>
                        <circle class="seal-ring" cx="80" cy="80" r="44"/>
                        <g class="seal-spin">
                            <text><textPath href="#seal-path" textLength="372" lengthAdjust="spacing">{{ mb_strtoupper((string) $seal->title) }} ·</textPath></text>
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
