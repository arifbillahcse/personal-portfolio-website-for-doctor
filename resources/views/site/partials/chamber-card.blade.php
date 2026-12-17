@php
    use App\Support\BangladeshPhone;
    use App\Support\ChamberHours;
    $tag = $headingTag ?? 'h3';
    $status = ChamberHours::status($chamber, now());
    $embed = $chamber->mapEmbedUrl($locale);
    $place = \Illuminate\Support\Str::before($chamber->name, ' —');
@endphp
{{-- A "visit pass": details on the left, a perforated seam, the live map on the right. --}}
<div class="visit" data-reveal>
    <article class="visit-card">
        <span class="status status-light {{ $status['open'] ? 'is-open' : '' }}" @if ($chamber->is($mainChamber)) data-status @endif><span class="status-dot"></span><span class="status-text">{{ $status['text'] }}</span></span>
        <{{ $tag }} class="chamber-name">{{ $chamber->name }}</{{ $tag }}>

        <ul class="ch-info">
            <li>
                <x-ui-icon name="pin" />
                <div>@if ($chamber->room)<strong>{{ $chamber->room }}</strong>@endif<span>{{ $chamber->address }}</span></div>
            </li>
            <li>
                <x-ui-icon name="clock" />
                <div>
                    @foreach (ChamberHours::summary($chamber) as $line)<strong>{{ $line }}</strong>@endforeach
                    @if ($chamber->notes)<span>{{ $chamber->notes }}</span>@endif
                </div>
            </li>
        </ul>

        <ol class="week" @if ($chamber->is($mainChamber)) data-week @endif aria-label="{{ __('site.chamber.hours') }}">
            @foreach (ChamberHours::WEEK as $day)
                <li data-day="{{ $day }}" class="{{ $chamber->isOpenOn($day) ? '' : 'off' }}">
                    {{ __('site.days.short.'.$day) }}@unless ($chamber->isOpenOn($day))<span class="sr-only"> — {{ __('site.chamber.closed') }}</span>@endunless
                </li>
            @endforeach
        </ol>

        @if ($chamber->phones)
            <div class="ch-phones">
                @foreach ($chamber->phones as $phone)
                    <a href="tel:{{ BangladeshPhone::toE164($phone) }}"><span>{{ __('site.chamber.serial') }} {{ local_digits($loop->iteration) }}</span><strong>{{ BangladeshPhone::format($phone, $locale) }}</strong></a>
                @endforeach
            </div>
        @endif
        {{-- The site's landlines belong to the main chamber. --}}
        @if ($landlines && $chamber->is($mainChamber))
            <div class="ch-land">
                <span>{{ __('site.call.landline') }}</span>
                <ul>
                    @foreach ($landlines as $phone)
                        <li><a href="tel:{{ BangladeshPhone::toE164($phone) }}">{{ BangladeshPhone::formatLandline($phone, $locale) }}</a></li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="cta-row">
            @if ($chamber->phones)
                <a class="btn btn-green magnetic" href="tel:{{ BangladeshPhone::toE164($chamber->phones[0]) }}">{{ __('site.cta.call_serial') }}</a>
            @endif
            @if ($chamber->map_url)
                <a class="btn btn-ghost" href="{{ $chamber->map_url }}" target="_blank" rel="noopener">{{ __('site.cta.directions') }}</a>
            @endif
        </div>
    </article>

    <figure class="map-card {{ $embed ? 'has-map' : '' }}">
        <svg viewBox="0 0 520 440" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
            <defs><pattern id="blocks-{{ $chamber->id }}" width="44" height="44" patternUnits="userSpaceOnUse"><rect x="4" y="4" width="36" height="36" rx="6" fill="#E7E0D2"/></pattern></defs>
            <rect width="520" height="440" fill="#F1ECE2"/>
            <rect width="520" height="440" fill="url(#blocks-{{ $chamber->id }})" opacity=".75"/>
            <path class="road road-main" d="M-20 250 C 120 236, 260 262, 540 226"/>
            <path class="road" d="M268 -20 C 262 120, 276 300, 262 460"/>
            <path class="road thin" d="M-20 96 C 140 110, 330 80, 540 108"/>
            <path class="road thin" d="M120 -20 L 150 460"/>
            <path class="road thin" d="M420 -20 C 400 160, 432 300, 410 460"/>
            <path class="route" pathLength="1" d="M60 420 C 110 340, 150 300, 200 262 S 250 244, 290 214"/>
            <g class="pin" transform="translate(290 214)">
                <circle class="pin-pulse" r="18"/><circle class="pin-pulse p2" r="18"/>
                <path d="M0 0c-14-14-20-22-20-32a20 20 0 0 1 40 0c0 10-6 18-20 32z" fill="#083D73"/>
                <circle cy="-32" r="7" fill="#fff"/>
            </g>
        </svg>
        @if ($embed)
            {{-- The drawing stays underneath as the placeholder while the map loads, or if it is blocked. --}}
            <iframe class="map-frame" src="{{ $embed }}" title="{{ __('site.chamber.map_title', ['place' => $place]) }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
        @else
            <figcaption>
                <strong>{{ $place }}</strong>
                <span>{{ $chamber->room }}</span>
            </figcaption>
        @endif
    </figure>
</div>
