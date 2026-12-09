{{-- Symptom index ("Start with a symptom"), on the services page between the night banner and
     the night plate, on paper. Left: the section head and a note on when to go to emergency
     instead. Right: a two-column hairline index of common symptoms, each numbered, with the
     conditions it is often linked to as pill links (with their icons) to the service pages.
     $symptoms comes from ServiceController::symptomIndex() (map in config/site.php). --}}
@php
    $num = fn (int $n) => local_digits(str_pad((string) $n, 2, '0', STR_PAD_LEFT));
@endphp
@if (($symptoms ?? collect())->isNotEmpty())
    <section class="symptoms" aria-labelledby="symptoms-title">
        <div class="container sx-grid">
            <div class="sx-side">
                <div class="section-head" data-reveal>
                    <p class="eyebrow"><span class="breath-dot"></span><span>{{ __('site.symptom_index.eyebrow') }}</span></p>
                    <h2 id="symptoms-title">{{ __('site.symptom_index.title') }} <em>{{ __('site.symptom_index.title_em') }}</em></h2>
                    <p class="lead">{{ __('site.symptom_index.lead') }}</p>
                </div>
                <div class="sx-urgent" role="note" data-reveal style="--d:.15s">
                    <span class="sx-urgent-icon"><x-ui-icon name="warning" /></span>
                    <p><strong>{{ __('site.symptom_index.urgent_title') }}</strong> {{ __('site.symptom_index.urgent_text') }}</p>
                </div>
            </div>
            <ol class="sx-list" aria-label="{{ __('site.symptom_index.list_label') }}" data-stagger>
                @foreach ($symptoms as $i => $symptom)
                    <li class="sx-item">
                        <span class="sx-n" aria-hidden="true">{{ $num($i + 1) }}</span>
                        <h3 class="sx-name">{{ __('site.symptom_index.items.'.$symptom['key']) }}</h3>
                        <ul class="sx-links">
                            @foreach ($symptom['services'] as $service)
                                <li><a href="{{ localized_route('services.show', ['slug' => $service->slug]) }}"><x-service-icon :name="$service->icon" /><span>{{ $service->title }}</span></a></li>
                            @endforeach
                        </ul>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>
@endif
