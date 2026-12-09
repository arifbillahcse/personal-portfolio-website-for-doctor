{{-- Videos / FAQ banner: air streams down the trachea into a bronchial tree and lights the air sacs at
     its tips, breathing in and out (canvas, drawn by site.js only while on screen). --}}
<section class="page-hero phx phx-air">
    <div class="ph-bg" aria-hidden="true"><canvas class="phx-air-canvas" data-airflow></canvas></div>
    <div class="container phx-grid">
        @include('site.partials.page-hero.copy')
        <p class="phx-air-cap" aria-hidden="true"><span></span>{{ __('site.page_hero.air') }}</p>
    </div>
</section>
