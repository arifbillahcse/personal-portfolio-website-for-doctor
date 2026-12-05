{{-- Services as an index: a numbered list of links, and (from tablet up) a
     sticky arch panel that previews the row under the pointer or focus.
     Params: $services, $headingTag (default h3; h2 when the page has no section heading) --}}
@php
    $tag = $headingTag ?? 'h3';
    $first = $services->first();
    $num = fn (int $n) => local_digits(str_pad((string) $n, 2, '0', STR_PAD_LEFT));
@endphp
@if ($first)
    <div class="svc-index" data-svc>
        <div class="svc-stage" aria-hidden="true">
            <svg class="svc-stage-lungs" viewBox="0 0 200 180" data-lungs="big"></svg>
            <div class="svc-stage-icon">
                @foreach ($services as $service)
                    <span class="{{ $loop->first ? 'is-active' : '' }}"><x-service-icon :name="$service->icon" /></span>
                @endforeach
            </div>
            <p class="svc-stage-num"><span data-stage-num>{{ $num(1) }}</span> / {{ $num($services->count()) }}</p>
            <p class="svc-stage-title" data-stage-title>{{ $first->title }}</p>
            <p class="svc-stage-text" data-stage-text>{{ $first->summary }}</p>
        </div>

        <ol class="svc-list" data-stagger>
            @foreach ($services as $service)
                <li>
                    <a class="svc-row {{ $loop->first ? 'is-active' : '' }}" href="{{ localized_route('services.show', ['slug' => $service->slug]) }}" data-index="{{ $loop->index }}">
                        <span class="svc-num" aria-hidden="true">{{ $num($loop->iteration) }}</span>
                        <span class="svc-body">
                            <{{ $tag }} class="svc-title">{{ $service->title }}</{{ $tag }}>
                            <span class="svc-sum">{{ $service->summary }}</span>
                        </span>
                        <span class="svc-go" aria-hidden="true"><x-ui-icon name="arrow" /></span>
                    </a>
                </li>
            @endforeach
        </ol>
    </div>
@endif
