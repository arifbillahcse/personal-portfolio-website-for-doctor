{{-- Error page that never touches the database (used for 500 / 503). --}}
<!doctype html>
<html lang="bn">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>{{ $titleEn }} · {{ config('app.name') }}</title>
    <style>
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; background: #EAF5FB; color: #14263A; font-family: "Hind Siliguri", Inter, system-ui, sans-serif; text-align: center; padding: 24px; }
        main { max-width: 560px; background: #fff; border-radius: 24px; padding: 40px 28px; box-shadow: 0 30px 60px -30px rgba(8, 61, 115, .35); }
        .code { font: 600 64px/1 Georgia, serif; color: #083D73; margin: 0 0 8px; }
        h1 { color: #083D73; font-size: 24px; margin: 0 0 6px; }
        p { color: #5B6B7C; margin: 6px 0; line-height: 1.6; }
        .phone { margin-top: 22px; font-size: 18px; }
        .phone a { color: #127F3A; font-weight: 700; text-decoration: none; }
    </style>
</head>
<body>
    <main>
        <p class="code">{{ $code }}</p>
        <h1>{{ $titleBn }}</h1>
        <p>{{ $textBn }}</p>
        <h1 lang="en" style="margin-top:22px">{{ $titleEn }}</h1>
        <p lang="en">{{ $textEn }}</p>
        @php($phone = config('site.fallback_phone'))
        <p class="phone">☎ <a href="tel:{{ \App\Support\BangladeshPhone::toE164($phone) }}">{{ \App\Support\BangladeshPhone::format($phone) }}</a></p>
    </main>
</body>
</html>
