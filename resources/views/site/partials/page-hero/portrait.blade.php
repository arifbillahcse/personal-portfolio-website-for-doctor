{{-- About banner, on sand: the doctor's name rising word by word, the About photo in an arch with a brass
     outline and the turning specialty seal, and the credentials running along the foot. --}}
@php($sealText = mb_strtoupper((string) $doctor->specialty))
<section class="page-hero phx phx-portrait" data-motion>
    <div class="container phx-grid">
        @include('site.partials.page-hero.copy', ['reveal' => true, 'light' => true])
        <div class="phx-portrait-art" aria-hidden="true">
            <figure class="phx-portrait-arch">
                <img src="{{ $doctor->aboutPhotoUrl('large') }}" @if ($srcset = $doctor->imageSrcset('about_photo')) srcset="{{ $srcset }}" sizes="340px" @endif alt="" decoding="async">
            </figure>
            <div class="ph-seal">
                <svg viewBox="0 0 160 160">
                    <defs><path id="ph-seal-path" d="M80 80m-60 0a60 60 0 1 1 120 0a60 60 0 1 1-120 0"/></defs>
                    <circle class="seal-disc" cx="80" cy="80" r="79"/>
                    <circle class="seal-ring" cx="80" cy="80" r="44"/>
                    <g class="seal-spin">
                        <text><textPath href="#ph-seal-path" textLength="372" lengthAdjust="spacing" data-ring="372">{{ $sealText }} ·</textPath></text>
                    </g>
                </svg>
                <span class="ph-seal-mark"><x-ui-icon name="lungs" /></span>
            </div>
        </div>
    </div>
    @if ($siteQualifications->isNotEmpty())
        {{-- The same credentials are listed in full further down the page, so this band is decoration. --}}
        <div class="ticker phx-portrait-band" aria-hidden="true">
            <ul class="ticker-track" data-ticker>
                @foreach ($siteQualifications as $q)
                    <li><strong>{{ $q->abbreviation }}</strong><span>{{ $q->title }}</span></li>
                @endforeach
            </ul>
        </div>
    @endif
</section>
