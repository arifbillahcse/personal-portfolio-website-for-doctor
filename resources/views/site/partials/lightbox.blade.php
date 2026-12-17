{{-- One lightbox per page for every [data-gallery] [data-full] item on it (site.js 10b). --}}
<dialog class="lightbox" data-lightbox aria-label="{{ __('site.gallery.title') }}" data-counter="{{ __('site.gallery.counter') }}">
    <figure>
        <img alt="" data-lightbox-img>
        <figcaption data-lightbox-caption></figcaption>
    </figure>
    <p class="lightbox-counter" data-lightbox-counter aria-live="polite"></p>
    <button type="button" class="lb-btn lb-close" data-lightbox-close aria-label="{{ __('site.gallery.close') }}">×</button>
    <button type="button" class="lb-btn lb-prev" data-lightbox-prev aria-label="{{ __('site.gallery.prev') }}">‹</button>
    <button type="button" class="lb-btn lb-next" data-lightbox-next aria-label="{{ __('site.gallery.next') }}">›</button>
</dialog>
