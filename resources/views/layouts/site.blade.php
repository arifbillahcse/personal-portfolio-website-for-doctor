@php
    $seo = app(\App\Settings\SeoSettings::class);
    $locale = app()->getLocale();
@endphp
<!doctype html>
<html lang="{{ $locale }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? $seo->title() }}</title>
    <meta name="description" content="{{ $description ?? $seo->description() }}">
    @unless ($seo->allow_indexing)
        <meta name="robots" content="noindex, nofollow">
    @endunless
    @foreach (config('site.locales') as $code => $meta)
        <link rel="alternate" hreflang="{{ $meta['hreflang'] }}" href="{{ \App\Support\Locales::switchUrl($code) }}">
    @endforeach
    <link rel="alternate" hreflang="x-default" href="{{ \App\Support\Locales::switchUrl(\App\Support\Locales::default()) }}">
    <meta name="theme-color" content="#083D73">
    {{-- Phase 3 replaces this with the full design system from /prototype. --}}
    <style>
        :root { --navy:#083D73; --green:#127F3A; --sky:#EAF5FB; --ink:#14263A; --muted:#5B6B7C; --border:#D6E2EC; }
        body { margin:0; font-family: Inter, "Hind Siliguri", system-ui, sans-serif; color:var(--ink); background:#fff; line-height:1.6; }
        .wrap { max-width: 960px; margin: 0 auto; padding: 32px 20px 64px; }
        header { display:flex; justify-content:space-between; align-items:center; gap:16px; padding-bottom:20px; border-bottom:1px solid var(--border); }
        h1, h2 { color: var(--navy); line-height:1.2; }
        a { color:#0B5CAB; }
        .pill { display:inline-block; padding:4px 12px; border-radius:999px; background:var(--sky); color:var(--navy); font-size:14px; margin:0 6px 6px 0; }
        .muted { color: var(--muted); }
        .card { border:1px solid var(--border); border-radius:16px; padding:20px; margin-top:16px; }
        .lang a { margin-left:12px; }
        .lang a[aria-current] { font-weight:700; text-decoration:none; color: var(--navy); }
    </style>
</head>
<body>
    <div class="wrap">
        <header>
            <strong>{{ $doctor->fullName() }}</strong>
            <nav class="lang" aria-label="Language">
                @foreach (config('site.locales') as $code => $meta)
                    <a href="{{ \App\Support\Locales::switchUrl($code) }}" hreflang="{{ $meta['hreflang'] }}" @if ($code === $locale) aria-current="true" @endif>{{ $meta['native'] }}</a>
                @endforeach
            </nav>
        </header>
        <main>
            @yield('content')
        </main>
    </div>
</body>
</html>
