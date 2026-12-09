{{-- Services banner: the chest on a lightbox film. The film flickers on, the chest draws itself in
     and a brass scan line keeps reading it from top to bottom. --}}
<section class="page-hero phx phx-xray" data-motion>
    <div class="ph-bg" aria-hidden="true"></div>
    <div class="container phx-grid">
        @include('site.partials.page-hero.copy')
        <div class="phx-xray-box" aria-hidden="true">
            <span class="phx-xray-clip"></span>
            <div class="phx-xray-film">
                <svg class="phx-xray-chest" viewBox="70 10 260 352" data-chest></svg>
                <span class="phx-xray-scan"></span>
                <span class="phx-xray-r">R</span><span class="phx-xray-pa">PA</span><span class="phx-xray-ruler"></span>
            </div>
            <p class="phx-xray-cap"><span></span>{{ __('site.page_hero.xray') }}</p>
        </div>
    </div>
</section>
