{{-- Career journey: a horizontal track from tablet up, vertical on phones. --}}
@php
    $degrees = $qualifications->where('type', \App\Enums\QualificationType::Degree);
    // A no-break space before each dot keeps the dot at the end of a line, never the start.
    $join = fn ($items) => $items->map(fn ($q) => $q->abbreviation)->implode("\u{00A0}· ");
@endphp
<ol class="journey" data-stagger>
    @if ($degrees->isNotEmpty())
        <li>
            <span class="j-dot" aria-hidden="true"></span>
            <p class="j-label">{{ __('site.about.education') }}</p>
            <h3>{{ $join($degrees) }}</h3>
            <p>{{ $degrees->map(fn ($q) => $q->title)->implode('; ') }}</p>
        </li>
    @endif
    @if ($fellowships->isNotEmpty())
        <li>
            <span class="j-dot" aria-hidden="true"></span>
            <p class="j-label">{{ __('site.about.fellowships') }}</p>
            <h3>{{ $join($fellowships) }}</h3>
            <p>{{ $fellowships->map(fn ($q) => $q->awarding_body ?: $q->title)->implode('; ') }}</p>
        </li>
    @endif
    @foreach ($positions as $position)
        <li>
            <span class="j-dot" aria-hidden="true"></span>
            <p class="j-label">@if ($position->start_year){{ local_digits($position->start_year) }}–{{ $position->is_current ? '' : local_digits($position->end_year ?? '') }}@else{{ __('site.about.career') }}@endif</p>
            <h3>{{ $position->title }}</h3>
            <p>{{ $position->institution }}@if ($position->description) — {{ $position->description }}@endif</p>
        </li>
    @endforeach
    @if ($mainChamber)
        <li class="is-now">
            <span class="j-dot" aria-hidden="true"></span>
            <p class="j-label">{{ __('site.about.today') }}</p>
            <h3>{{ \Illuminate\Support\Str::before($mainChamber->name, ' —') }}</h3>
            <p>{{ __('site.about.seeing_patients', ['hours' => implode('; ', $chamberHours)]) }}</p>
        </li>
    @endif
</ol>
