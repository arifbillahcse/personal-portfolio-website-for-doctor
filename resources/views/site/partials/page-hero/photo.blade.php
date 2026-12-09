{{-- Chamber banner: a photo of a consultation slowly drifting behind a night gradient, a light sweep,
     and glass chips with the main chamber's name and room (from the admin, so they never go stale).
     $photo (optional): another image under public/ to use instead. --}}
@php
    $chamber = $mainChamber;
    $place = $chamber ? trim(\Illuminate\Support\Str::before($chamber->name, ' — ')) : null;
    $branch = $chamber && str_contains($chamber->name, ' — ') ? trim(\Illuminate\Support\Str::after($chamber->name, ' — ')) : null;
    $building = $chamber && $chamber->address ? trim(\Illuminate\Support\Str::before($chamber->address, ',')) : null;
@endphp
<section class="page-hero phx phx-photo" data-motion>
    <div class="ph-bg" aria-hidden="true">
        <div class="phx-photo-pic"><img src="{{ asset($photo ?? 'assets/img/visit/consultation.webp') }}" alt="" fetchpriority="high" decoding="async"></div>
        <span class="phx-photo-sweep"></span>
    </div>
    <div class="container phx-grid">
        @include('site.partials.page-hero.copy')
        @if ($chamber)
            <div class="phx-chips" aria-hidden="true">
                <span class="phx-chip c1"><i><x-ui-icon name="pin" /></i><span><b>{{ $place }}</b>@if ($branch)<small>{{ $branch }}</small>@endif</span></span>
                @if ($chamber->room)
                    <span class="phx-chip c2"><i><x-ui-icon name="building" /></i><span><b>{{ $chamber->room }}</b>@if ($building)<small>{{ $building }}</small>@endif</span></span>
                @endif
            </div>
        @endif
    </div>
</section>
