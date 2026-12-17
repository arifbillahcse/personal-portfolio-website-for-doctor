@php
    use App\Support\BangladeshPhone;
    use App\Support\Locales;
    use Illuminate\Support\Facades\Vite;

    $pageTitle = trim($__env->yieldContent('title'));
    $pageTitle = $pageTitle !== '' ? $pageTitle.' | '.$doctor->fullName() : $seo->title();
    $pageDescription = trim($__env->yieldContent('description')) ?: $seo->description();
    $nav = [
        'about' => 'about',
        'services' => 'services.*',
        'chamber' => 'chamber',
        'videos' => 'videos',
        'articles' => 'articles.*',
        'faq' => 'faq',
    ];
    $isActive = fn (string $pattern) => request()->routeIs($locale.'.'.$pattern);
    $primaryPhone = $general->primary_phone;
    $whatsapp = $general->whatsapp_number;
    $announcement = $general->announcement($locale);
    $siteData = [
        'locale' => $locale,
        'timezone' => config('site.timezone'),
        'schedule' => $mainChamber?->schedule ?? [],
        'closedWeekdays' => $mainChamber
            ? array_values(array_filter(range(0, 6), fn ($d) => ! $mainChamber->isOpenOn($d)))
            : config('site.appointments.closed_weekdays'),
        'days' => __('site.days.long'),
        'strings' => [
            ...__('site.status'),
            'err_name' => __('site.form.err_name'),
            'err_phone' => __('site.form.err_phone'),
            'err_date' => __('site.form.err_date'),
            'err_past' => __('site.form.err_past'),
            'err_closed' => __('site.form.err_closed'),
        ],
    ];
@endphp
<!doctype html>
<html lang="{{ $locale }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    @if (! $seo->allow_indexing)
        <meta name="robots" content="noindex, nofollow">
    @elseif (trim($__env->yieldContent('noindex')) !== '')
        {{-- Empty listing pages (no videos/photos yet): keep them out of the index. --}}
        <meta name="robots" content="noindex, follow">
    @else
        <link rel="canonical" href="{{ url()->current() }}">
    @endif
    @foreach (config('site.locales') as $code => $meta)
        <link rel="alternate" hreflang="{{ $meta['hreflang'] }}" href="{{ Locales::switchUrl($code) }}">
    @endforeach
    <link rel="alternate" hreflang="x-default" href="{{ Locales::switchUrl($defaultLocale) }}">
    @if ($seo->google_site_verification)
        <meta name="google-site-verification" content="{{ $seo->google_site_verification }}">
    @endif

    <meta name="theme-color" content="#083D73">
    <link rel="icon" href="{{ asset('icons/icon.svg') }}" type="image/svg+xml">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="32x32">
    <link rel="apple-touch-icon" href="{{ asset('icons/apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:url" content="{{ url()->current() }}">
    @if ($shareCard = \App\Support\ShareCard::url())
        <meta property="og:image" content="{{ $shareCard }}">
        <meta property="og:image:width" content="{{ \App\Support\ShareCard::WIDTH }}">
        <meta property="og:image:height" content="{{ \App\Support\ShareCard::HEIGHT }}">
        <meta property="og:image:alt" content="{{ $doctor->fullName() }} — {{ $doctor->specialty }}">
        <meta name="twitter:image" content="{{ $shareCard }}">
    @else
        <meta property="og:image" content="{{ $doctor->portraitUrl('large') }}">
    @endif
    <meta property="og:locale" content="{{ $locale === 'bn' ? 'bn_BD' : 'en_US' }}">
    <meta property="og:site_name" content="{{ $doctor->fullName() }}">
    <meta name="twitter:card" content="summary_large_image">

    {{ \App\Support\Seo\JsonLd::script(\App\Support\Seo\JsonLd::site($doctor, $mainChamber, $general, $siteQualifications)) }}
    @stack('schema')

    @if (is_file(public_path('fonts/fonts.css')))
        {{-- Self-hosted fonts (php artisan site:fetch-fonts) --}}
        <link rel="stylesheet" href="{{ asset_v('fonts/fonts.css') }}">
    @else
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="{{ config('site.google_fonts_url') }}" rel="stylesheet">
    @endif
    <link rel="stylesheet" href="{{ asset_v('assets/css/site.css') }}">
    @stack('head')
    <script nonce="{{ Vite::cspNonce() }}">document.documentElement.classList.add('js');</script>

    @if ($seo->ga4_measurement_id)
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ $seo->ga4_measurement_id }}"></script>
        <script nonce="{{ Vite::cspNonce() }}">window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config',@json($seo->ga4_measurement_id),{anonymize_ip:true});</script>
    @endif
</head>
<body>
    <a class="skip-link" href="#main">{{ __('site.skip') }}</a>
    <div class="scroll-progress" aria-hidden="true"></div>

    @if ($announcement)
        <div class="announcement" role="status">{{ $announcement }}</div>
    @endif

    {{-- Top bar --}}
    <div class="topbar">
        <div class="container topbar-inner">
            <p class="topbar-place">
                <x-ui-icon name="pin" />
                <span>{{ $mainChamber?->room ? $mainChamber->room.' · ' : '' }}{{ $chamberHours[0] ?? '' }}</span>
            </p>
            <div class="topbar-right">
                @if ($chamberStatus)
                    <span class="status {{ $chamberStatus['open'] ? 'is-open' : '' }}" data-status><span class="status-dot"></span><span class="status-text">{{ $chamberStatus['text'] }}</span></span>
                @endif
                <a class="topbar-phone" href="tel:{{ BangladeshPhone::toE164($primaryPhone) }}">{{ __('site.top.appointment') }} <strong>{{ BangladeshPhone::format($primaryPhone, $locale) }}</strong></a>
                @foreach ($otherLocales as $code => $meta)
                    <a class="lang-toggle" href="{{ Locales::switchUrl($code) }}" hreflang="{{ $meta['hreflang'] }}" lang="{{ $code }}">{{ $meta['native'] }}</a>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Header --}}
    <header class="site-header" data-header>
        <div class="container nav">
            <a class="brand" href="{{ localized_route('home') }}">
                <span class="brand-mark" aria-hidden="true"><x-ui-icon name="lungs" /></span>
                <span class="brand-text">
                    <span class="brand-name">{{ $doctor->fullName() }}</span>
                    <span class="brand-sub">{{ $doctor->specialty }}</span>
                </span>
            </a>

            <nav class="nav-links" aria-label="{{ __('site.main_nav') }}">
                @foreach ($nav as $key => $pattern)
                    <a href="{{ localized_route($key === 'services' ? 'services.index' : ($key === 'articles' ? 'articles.index' : $key)) }}" @if ($isActive($pattern)) aria-current="page" @endif>{{ __('site.nav.'.$key) }}</a>
                @endforeach
            </nav>

            <div class="nav-actions">
                <a class="btn btn-green btn-sm magnetic" href="{{ localized_route('appointment') }}#serial-form">{{ __('site.cta.book') }}</a>
                <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="mobile-menu" data-menu-toggle>
                    <span></span><span></span><span class="sr-only">{{ __('site.menu') }}</span>
                </button>
            </div>
        </div>

        <div class="mobile-menu" id="mobile-menu" hidden>
            <nav class="container" aria-label="{{ __('site.menu') }}">
                @foreach ($nav as $key => $pattern)
                    <a href="{{ localized_route($key === 'services' ? 'services.index' : ($key === 'articles' ? 'articles.index' : $key)) }}" @if ($isActive($pattern)) aria-current="page" @endif>{{ __('site.nav.'.$key) }}</a>
                @endforeach
                <a href="{{ localized_route('reviews') }}" @if ($isActive('reviews')) aria-current="page" @endif>{{ __('site.nav.reviews') }}</a>
                <a href="{{ localized_route('gallery') }}" @if ($isActive('gallery')) aria-current="page" @endif>{{ __('site.nav.gallery') }}</a>
                @foreach ($otherLocales as $code => $meta)
                    <a href="{{ Locales::switchUrl($code) }}" hreflang="{{ $meta['hreflang'] }}" lang="{{ $code }}">{{ $meta['native'] }}</a>
                @endforeach
                <a class="btn btn-green" href="{{ localized_route('appointment') }}#serial-form">{{ __('site.cta.book') }}</a>
            </nav>
        </div>
    </header>

    <main id="main">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="site-footer">
        <div class="container">
            {{-- Closing call: the serial line on the left, booking and the first number on the right. --}}
            <div class="footer-top">
                <div class="footer-desk">
                    <p class="footer-eyebrow">{{ __('site.footer.desk') }}</p>
                    <p class="footer-say">{{ __('site.footer.say') }} <em>{{ __('site.footer.say_em') }}</em></p>
                    @if ($chamberHours)
                        <p class="footer-hours"><x-ui-icon name="clock" /><span>{{ implode(' · ', $chamberHours) }}</span>@if ($chamberClosed)<span class="footer-closed">· {{ __('site.footer.closed', ['days' => implode(', ', $chamberClosed)]) }}</span>@endif</p>
                    @endif
                </div>
                <div class="footer-cta">
                    <a class="btn btn-green" href="{{ localized_route('appointment') }}#serial-form"><span>{{ __('site.footer.book') }}</span><x-ui-icon name="arrow" /></a>
                    @if ($phones)
                        <p class="footer-call"><small>{{ __('site.footer.or_call') }}</small><a href="tel:{{ BangladeshPhone::toE164($phones[0]) }}">{{ BangladeshPhone::format($phones[0], $locale) }}</a></p>
                    @endif
                </div>
            </div>

            <div class="footer-grid">
                <div class="footer-visit">
                    <h2>{{ __('site.footer.visit') }}</h2>
                    @if ($mainChamber)
                        <p><strong>{{ $mainChamber->name }}</strong>@if ($mainChamber->room){{ $mainChamber->room }}@endif</p>
                        <p>{{ $mainChamber->address }}</p>
                        @if ($mainChamber->map_url)
                            <a class="footer-go" href="{{ $mainChamber->map_url }}" target="_blank" rel="noopener">{{ __('site.cta.directions') }}<x-ui-icon name="arrow" /></a>
                        @endif
                    @endif
                </div>
                @if ($phones || $landlines)
                    <div class="footer-call-list">
                        <h2>{{ __('site.footer.call') }}</h2>
                        @if ($phones)
                            <h3>{{ __('site.call.mobile') }}</h3>
                            <ul class="footer-nums is-mobile">
                                @foreach ($phones as $phone)
                                    <li><a href="tel:{{ BangladeshPhone::toE164($phone) }}">{{ BangladeshPhone::format($phone, $locale) }}</a></li>
                                @endforeach
                            </ul>
                        @endif
                        @if ($landlines)
                            <h3>{{ __('site.call.landline') }}</h3>
                            <ul class="footer-nums">
                                @foreach ($landlines as $phone)
                                    <li><a href="tel:{{ BangladeshPhone::toE164($phone) }}">{{ BangladeshPhone::formatLandline($phone, $locale) }}</a></li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                @endif
                <div class="footer-links">
                    <h2>{{ __('site.footer.links') }}</h2>
                    <ul>
                        <li><a href="{{ localized_route('about') }}">{{ __('site.nav.about') }}</a></li>
                        <li><a href="{{ localized_route('services.index') }}">{{ __('site.nav.services') }}</a></li>
                        <li><a href="{{ localized_route('reviews') }}">{{ __('site.nav.reviews') }}</a></li>
                        <li><a href="{{ localized_route('gallery') }}">{{ __('site.nav.gallery') }}</a></li>
                        <li><a href="{{ localized_route('faq') }}">{{ __('site.nav.faq') }}</a></li>
                        <li><a href="{{ localized_route('appointment') }}#serial-form">{{ __('site.cta.book') }}</a></li>
                        <li><a href="{{ localized_route('serial-status') }}">{{ __('site.serial_status.check_link') }}</a></li>
                    </ul>
                </div>
                <div class="footer-follow">
                    <h2>{{ __('site.footer.follow') }}</h2>
                    @if ($general->facebook_url)
                        {{-- Facebook page card: portrait in a turning blue-and-brass ring, name, Follow button that
                             sends up a like and a heart on hover; an offset brass outline behind. --}}
                        <div class="fb-wrap">
                            <a class="fb-card" href="{{ $general->facebook_url }}" target="_blank" rel="noopener">
                                <span class="fb-ava">
                                    <span class="fb-pic"><img src="{{ $doctor->portraitUrl('thumb') }}" alt="" width="64" height="64" loading="lazy" decoding="async"></span>
                                    <span class="fb-badge" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M15.1 24v-9.3h3.1l.5-3.6h-3.6V8.8c0-1 .3-1.8 1.8-1.8h1.9V3.8a26 26 0 0 0-2.8-.1c-2.8 0-4.7 1.7-4.7 4.8v2.6H8.2v3.6h3.1V24z"/></svg></span>
                                </span>
                                <span class="fb-text">
                                    <span class="fb-name">{{ $doctor->fullName() }}</span>
                                    <span class="fb-meta">{{ __('site.footer.fb_page') }}</span>
                                </span>
                                <span class="fb-btn">
                                    <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M15.1 24v-9.3h3.1l.5-3.6h-3.6V8.8c0-1 .3-1.8 1.8-1.8h1.9V3.8a26 26 0 0 0-2.8-.1c-2.8 0-4.7 1.7-4.7 4.8v2.6H8.2v3.6h3.1V24z"/></svg>{{ __('site.footer.fb_follow') }}
                                    <span class="fb-react fb-like" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M2.5 10.5h3.2v10H2.5zM7.5 20.5h8.9a2.2 2.2 0 0 0 2.1-1.7l1.4-6.4a2.2 2.2 0 0 0-2.1-2.7h-3.9l.6-3.4a1.9 1.9 0 0 0-1.9-2.2h-.3l-4.8 6.4z"/></svg></span>
                                    <span class="fb-react fb-love" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 20.5S3 15.2 3 9.3C3 6.4 5.2 4.5 7.6 4.5c1.9 0 3.4 1 4.4 2.6 1-1.6 2.5-2.6 4.4-2.6 2.4 0 4.6 1.9 4.6 4.8 0 5.9-9 11.2-9 11.2z"/></svg></span>
                                </span>
                            </a>
                        </div>
                    @endif
                    @if ($general->youtube_url || $general->google_reviews_url || $general->chamber_website_url)
                        <ul class="footer-social">
                            @if ($general->youtube_url)<li><a href="{{ $general->youtube_url }}" target="_blank" rel="noopener"><x-ui-icon name="play" />YouTube<x-ui-icon name="arrow" class="out" /></a></li>@endif
                            @if ($general->google_reviews_url)<li><a href="{{ $general->google_reviews_url }}" target="_blank" rel="noopener"><x-ui-icon name="star" />{{ __('site.footer.google') }}<x-ui-icon name="arrow" class="out" /></a></li>@endif
                            @if ($general->chamber_website_url)<li><a href="{{ $general->chamber_website_url }}" target="_blank" rel="noopener"><x-ui-icon name="globe" />{{ __('site.footer.website') }}<x-ui-icon name="arrow" class="out" /></a></li>@endif
                        </ul>
                    @endif
                </div>
            </div>
        </div>
        <div class="container footer-bottom">
            <p>© {{ local_digits(now()->year) }} {{ $doctor->fullName() }}</p>
            <p class="footer-credit">{!! __('site.footer.credit', ['company' => '<a href="https://softorio.com/" target="_blank" rel="noopener">Softorio</a>']) !!}</p>
        </div>
    </footer>

    {{-- Phone action bar --}}
    <nav class="action-bar" aria-label="{{ __('site.quick_actions') }}">
        <a href="tel:{{ BangladeshPhone::toE164($primaryPhone) }}" class="ab-call"><x-ui-icon name="phone" /><span>{{ __('site.bar.call') }}</span></a>
        @if ($whatsapp)
            <a href="https://wa.me/{{ ltrim(BangladeshPhone::toE164($whatsapp), '+') }}" class="ab-wa" target="_blank" rel="noopener"><x-ui-icon name="whatsapp" /><span>{{ __('site.bar.whatsapp') }}</span></a>
        @endif
        <a href="{{ localized_route('appointment') }}#serial-form" class="ab-book"><x-ui-icon name="calendar" /><span>{{ __('site.bar.book') }}</span></a>
    </nav>

    <script nonce="{{ Vite::cspNonce() }}">window.SITE = @json($siteData);</script>
    <script src="{{ asset_v('assets/js/site.js') }}" defer></script>
</body>
</html>
