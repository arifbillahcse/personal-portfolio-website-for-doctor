{{-- Health tips banner: a breathing guide (in 4s, hold 1s, out 5s) and the same breath drawn as a curve
     running along the foot like a monitor trace. site.js moves both, only while on screen. --}}
<section class="page-hero phx phx-breath" data-breath data-in="{{ __('site.page_hero.breath.in') }}" data-hold="{{ __('site.page_hero.breath.hold') }}" data-out="{{ __('site.page_hero.breath.out') }}">
    <div class="ph-bg" aria-hidden="true">
        <div class="phx-breath-wave">
            <svg viewBox="0 0 1440 150" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="phx-breath-fill" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#D8BC86" stop-opacity=".22"/><stop offset="1" stop-color="#D8BC86" stop-opacity="0"/></linearGradient>
                    <linearGradient id="phx-breath-fade" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#fff" stop-opacity="0"/><stop offset=".18" stop-color="#fff"/><stop offset="1" stop-color="#fff"/></linearGradient>
                    <mask id="phx-breath-mask"><rect width="1440" height="150" fill="url(#phx-breath-fade)"/></mask>
                </defs>
                <g class="phx-breath-grid"></g>
                <g mask="url(#phx-breath-mask)"><path class="phx-breath-area" d=""/><path class="phx-breath-line" d=""/></g>
            </svg>
            <span class="phx-breath-cursor"></span><span class="phx-breath-dot"></span>
        </div>
    </div>
    <div class="container phx-grid">
        @include('site.partials.page-hero.copy')
        <div class="phx-breath-guide" aria-hidden="true">
            <span class="phx-breath-ring"></span><span class="phx-breath-ring"></span><span class="phx-breath-ring"></span>
            <span class="phx-breath-core"><small>{{ __('site.page_hero.breathe') }}</small><b class="phx-breath-word">{{ __('site.page_hero.breath.in') }}</b><em class="phx-breath-count">{{ local_digits(4) }}</em></span>
        </div>
        <p class="phx-breath-legend" aria-hidden="true"><span><i></i>{{ __('site.page_hero.legend.in') }}</span><span><i></i>{{ __('site.page_hero.legend.hold') }}</span><span><i></i>{{ __('site.page_hero.legend.out') }}</span></p>
    </div>
</section>
