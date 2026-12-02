{{-- Params: $services --}}
<div class="services-grid" data-stagger>
    @foreach ($services as $service)
        <a class="svc-card" href="{{ localized_route('services.show', ['slug' => $service->slug]) }}">
            <span class="svc-num">{{ local_digits(str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT)) }}</span>
            <span class="svc-icon"><x-service-icon :name="$service->icon" /></span>
            <h3>{{ $service->title }}</h3>
            <p>{{ $service->summary }}</p>
            <span class="more"><span>{{ __('site.cta.learn_more') }}</span> <x-ui-icon name="arrow" /></span>
        </a>
    @endforeach
</div>
