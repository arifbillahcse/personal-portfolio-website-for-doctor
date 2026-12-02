{{-- Params: $services, $headingTag (default h3; h2 when the page has no section heading) --}}
@php($tag = $headingTag ?? 'h3')
<div class="services-grid" data-stagger>
    @foreach ($services as $service)
        <a class="svc-card" href="{{ localized_route('services.show', ['slug' => $service->slug]) }}">
            <span class="svc-num" aria-hidden="true">{{ local_digits(str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT)) }}</span>
            <span class="svc-icon"><x-service-icon :name="$service->icon" /></span>
            <{{ $tag }} class="svc-title">{{ $service->title }}</{{ $tag }}>
            <p>{{ $service->summary }}</p>
            <span class="more"><span>{{ __('site.cta.learn_more') }}</span> <x-ui-icon name="arrow" /></span>
        </a>
    @endforeach
</div>
