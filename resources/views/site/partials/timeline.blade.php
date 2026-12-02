@php
    $degrees = $qualifications->where('type', \App\Enums\QualificationType::Degree);
    $join = fn ($items) => $items->map(fn ($q) => $q->abbreviation)->implode(' · ');
@endphp
<ol class="timeline" data-timeline>
    <span class="timeline-fill" aria-hidden="true"></span>
    @if ($degrees->isNotEmpty())
        <li data-reveal>
            <span class="t-dot" aria-hidden="true"></span>
            <p class="t-label">{{ __('site.about.education') }}</p>
            <h3>{{ $join($degrees) }}</h3>
            <p>{{ $degrees->map(fn ($q) => $q->title)->implode('; ') }}</p>
        </li>
    @endif
    @if ($fellowships->isNotEmpty())
        <li data-reveal>
            <span class="t-dot" aria-hidden="true"></span>
            <p class="t-label">{{ __('site.about.fellowships') }}</p>
            <h3>{{ $join($fellowships) }}</h3>
            <p>{{ $fellowships->map(fn ($q) => $q->awarding_body ?: $q->title)->implode('; ') }}</p>
        </li>
    @endif
    @foreach ($positions as $position)
        <li data-reveal>
            <span class="t-dot" aria-hidden="true"></span>
            <p class="t-label">{{ $position->institution }}@if ($position->start_year) · {{ local_digits($position->start_year) }}–{{ $position->is_current ? '' : local_digits($position->end_year ?? '') }}@endif</p>
            <h3>{{ $position->title }}</h3>
            @if ($position->description)<p>{{ $position->description }}</p>@endif
        </li>
    @endforeach
    @if ($mainChamber)
        <li data-reveal>
            <span class="t-dot" aria-hidden="true"></span>
            <p class="t-label">{{ __('site.about.today') }}</p>
            <h3>{{ $mainChamber->name }}</h3>
            <p>{{ __('site.about.seeing_patients', ['hours' => implode('; ', $chamberHours)]) }}</p>
        </li>
    @endif
</ol>
