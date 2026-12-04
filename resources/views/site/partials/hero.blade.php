@php
    $highlighted = $positions->where('is_highlighted', true)->take(2);
    $badges = $fellowships->take(2);
    $short = fn (string $abbr) => trim(preg_replace('/\s*\(.*\)$/', '', $abbr));
    // The last word of the name gets the hand-drawn underline.
    $nameWords = preg_split('/\s+/u', trim((string) $doctor->name));
    $nameEnd = array_pop($nameWords);
    $nameStart = implode(' ', $nameWords);
@endphp
<section class="hero" id="top">
    <svg class="airflow" viewBox="0 0 1440 640" preserveAspectRatio="none" aria-hidden="true">
        <path d="M-60 470 C 260 380, 520 560, 860 450 S 1300 300, 1520 380"/>
        <path d="M-60 520 C 300 450, 560 620, 900 500 S 1320 380, 1520 440"/>
        <path d="M-60 140 C 240 220, 560 60, 900 150 S 1280 260, 1520 170"/>
        <path class="streak" pathLength="1000" d="M-60 470 C 260 380, 520 560, 860 450 S 1300 300, 1520 380"/>
        <path class="streak s2" pathLength="1000" d="M-60 140 C 240 220, 560 60, 900 150 S 1280 260, 1520 170"/>
    </svg>

    <div class="container hero-grid">
        <div class="hero-intro">
            <p class="eyebrow-pill" data-reveal><span class="breath-dot"></span><span>{{ $doctor->specialty }}</span></p>

            {{-- Rendered on the server and animated with CSS only: this is the
                 page's largest text, so it must paint without waiting for JS. --}}
            <h1 class="hero-title">
                <span class="pre">{{ $doctor->title_prefix }}</span>
                <span class="name">@if ($nameStart !== ''){{ $nameStart }} @endif<em>{{ $nameEnd }}<svg class="underline" viewBox="0 0 200 12" preserveAspectRatio="none" aria-hidden="true"><path pathLength="1" d="M3 8C42 3 92 2 140 5S188 9 197 4"/></svg></em></span>
            </h1>

            @if ($highlighted->isNotEmpty())
                <ul class="hero-roles" data-reveal style="--d:.5s">
                    @foreach ($highlighted as $position)
                        <li>
                            <x-ui-icon :name="$loop->first ? 'building' : 'cap'" />
                            <span><strong>{{ $position->title }},</strong> {{ $position->institution }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div class="hero-visual" data-hero-visual>
            <div class="rings" aria-hidden="true"><span></span><span></span><span></span></div>
            <div class="arch-outline" aria-hidden="true"></div>
            <figure class="arch">
                <img src="{{ $doctor->portraitUrl('large') }}" alt="{{ $doctor->fullName() }}" fetchpriority="high">
            </figure>

            @foreach ($badges as $badge)
                <div class="float-badge fb-{{ $loop->iteration }}" aria-hidden="true">
                    <strong>{{ $short($badge->getTranslation('abbreviation', 'en')) }}</strong>
                    <span>{{ $badge->location }}</span>
                </div>
            @endforeach

            <div class="lung-card">
                <svg class="lungs" viewBox="0 0 200 180" data-lungs aria-hidden="true"></svg>
                <div>
                    <strong>{{ __('site.hero.lung_title') }}</strong>
                    <span>{{ __('site.hero.lung_text') }}</span>
                </div>
            </div>
        </div>

        <div class="hero-actions">
            @if ($qualifications->isNotEmpty())
                <ul class="chips" data-stagger aria-label="{{ __('site.creds.eyebrow') }}">
                    @foreach ($qualifications as $q)
                        <li>{{ $q->abbreviation }}</li>
                    @endforeach
                </ul>
            @endif

            <div class="cta-row" data-reveal style="--d:.9s">
                <a class="btn btn-green btn-lg magnetic" href="{{ localized_route('appointment') }}#serial-form">
                    <span>{{ __('site.cta.book') }}</span><x-ui-icon name="arrow" />
                </a>
                <a class="btn btn-blue btn-lg magnetic" href="tel:{{ \App\Support\BangladeshPhone::toE164($general->primary_phone) }}">
                    <x-ui-icon name="phone" /><span>{{ __('site.cta.call') }}</span>
                </a>
            </div>

            <ul class="hero-meta" data-reveal style="--d:1.05s">
                @foreach ($chamberHours as $line)
                    <li><x-ui-icon name="calendar" /><span>{{ $line }}</span></li>
                @endforeach
                @if ($mainChamber)
                    <li><x-ui-icon name="pin" /><span>{{ \Illuminate\Support\Str::before($mainChamber->name, ' —') }}</span></li>
                @endif
            </ul>
        </div>
    </div>
</section>
