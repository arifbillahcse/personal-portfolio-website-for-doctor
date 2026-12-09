{{-- Services as an anatomy plate ("Plate"): a night panel with breathing glass lungs (built by
     site.js into [data-lungs3d]) in rings at the centre and the services labelled down both sides (the first half left, the rest right), each
     label with its icon, number, title and summary, and a brass leader line pointing in. Below
     960px the lungs sit on top and the labels form one list (two columns on tablets).
     Params: $services, $headingTag (default h3; h2 when the page has no section heading),
             $withHead (the eyebrow, title and lead inside the panel: the homepage) --}}
@php
    $tag = $headingTag ?? 'h3';
    $num = fn (int $n) => local_digits(str_pad((string) $n, 2, '0', STR_PAD_LEFT));
    $sides = $services->values()->chunk((int) ceil($services->count() / 2));
@endphp
@if ($services->isNotEmpty())
    <div class="svc-plate">
        @if ($withHead ?? false)
            <div class="section-head on-dark svc-head" data-reveal>
                <p class="eyebrow"><span class="breath-dot"></span><span>{{ __('site.services.eyebrow') }}</span></p>
                <h2>{{ __('site.services.title') }}</h2>
                <p class="lead">{{ __('site.services.lead') }}</p>
            </div>
        @endif
        <div class="svc-board">
            @foreach ($sides as $side)
                <ol class="svc-col {{ $loop->first ? 'is-left' : 'is-right' }}" start="{{ $side->keys()->first() + 1 }}" data-stagger>
                    @foreach ($side as $i => $service)
                        <li>
                            <a class="svc-item" href="{{ localized_route('services.show', ['slug' => $service->slug]) }}">
                                <span class="svc-chip" aria-hidden="true"><x-service-icon :name="$service->icon" /></span>
                                <span class="svc-text">
                                    <span class="svc-num" aria-hidden="true">{{ $num($i + 1) }}</span>
                                    <{{ $tag }} class="svc-title">{{ $service->title }}</{{ $tag }}>
                                    <span class="svc-sum">{{ $service->summary }}</span>
                                </span>
                            </a>
                        </li>
                    @endforeach
                </ol>
                @if ($loop->first)
                    <div class="svc-heart" aria-hidden="true">
                        <span class="svc-ring"></span><span class="svc-ring"></span><span class="svc-ring"></span>
                        <div class="svc-lungs3d" data-lungs3d></div>
                        <span class="svc-cap">{{ __('site.services.plate_caption', ['count' => local_digits((string) $services->count())]) }}</span>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
@endif
