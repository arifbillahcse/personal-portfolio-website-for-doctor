{{-- Homepage credentials, as a bento on night: education in a tall card, the fellowships as
     medallions, one numbered card per position, and today's chamber with its live status.
     (The About page keeps the journey timeline.) --}}
@php
    use Illuminate\Support\Str;

    $degrees = $qualifications->where('type', \App\Enums\QualificationType::Degree)->values();
    // Medallions use the English mark, as the hero seal does: "FRCP (Edin)" -> ["FRCP", "Edin"].
    $medal = fn ($q) => preg_match('/^(.*?)\s*\((.*)\)$/u', (string) $q->getTranslation('abbreviation', 'en'), $m)
        ? [$m[1], $m[2]]
        : [(string) $q->getTranslation('abbreviation', 'en'), ''];
@endphp
<div class="cv">
    <div class="cv-head" data-reveal>
        <div>
            <p class="cv-eyebrow">{{ __('site.creds.eyebrow') }}</p>
            <h3 class="cv-title">{{ __('site.creds.title') }}</h3>
        </div>
    </div>

    <div @class(['cv-grid', 'no-edu' => $degrees->isEmpty(), 'no-fellow' => $fellowships->isEmpty()]) data-stagger>
        @if ($degrees->isNotEmpty())
            <article class="cv-tile cv-edu">
                <p class="cv-label"><x-ui-icon name="cap" /><span>{{ __('site.about.education') }}</span></p>
                <ol class="cv-degrees">
                    @foreach ($degrees as $q)
                        <li><strong>{{ $q->abbreviation }}</strong><span>{{ $q->title }}</span></li>
                    @endforeach
                </ol>
            </article>
        @endif

        @if ($fellowships->isNotEmpty())
            <article class="cv-tile cv-fellow">
                <p class="cv-label"><x-ui-icon name="star" /><span>{{ __('site.about.fellowships') }}</span></p>
                <ul class="cv-medals">
                    @foreach ($fellowships as $q)
                        @php [$main, $sub] = $medal($q); @endphp
                        <li>
                            <span class="cv-medal" aria-hidden="true"><strong>{{ $main }}</strong>@if ($sub !== '')<small>{{ $sub }}</small>@endif</span>
                            <span class="cv-medal-body"><span class="sr-only">{{ $q->abbreviation }}: </span>{{ $q->awarding_body ?: $q->title }}</span>
                        </li>
                    @endforeach
                </ul>
            </article>
        @endif

        @if ($positions->isNotEmpty())
            <div class="cv-career">
                @foreach ($positions as $position)
                    <article class="cv-tile cv-pos">
                        <div class="cv-pos-top">
                            <p class="cv-label"><x-ui-icon name="building" /><span>@if ($position->start_year){{ local_digits($position->start_year) }}–{{ $position->is_current ? '' : local_digits($position->end_year ?? '') }}@else{{ __('site.about.career') }}@endif</span></p>
                            <span class="cv-num" aria-hidden="true">{{ local_digits(sprintf('%02d', $loop->iteration)) }}</span>
                        </div>
                        <h4>{{ $position->title }}</h4>
                        <p class="cv-sub">{{ $position->institution }}@if ($position->description) — {{ $position->description }}@endif</p>
                    </article>
                @endforeach
            </div>
        @endif

        @if ($mainChamber)
            <a class="cv-tile cv-today" href="{{ localized_route('chamber') }}">
                <span class="cv-label"><x-ui-icon name="pin" /><span>{{ __('site.about.today') }}</span></span>
                <strong class="cv-today-name">{{ Str::before($mainChamber->name, ' —') }}</strong>
                @if ($chamberStatus)
                    <span class="status status-dark {{ $chamberStatus['open'] ? 'is-open' : '' }}" data-status><span class="status-dot"></span><span class="status-text">{{ $chamberStatus['text'] }}</span></span>
                @endif
                <span class="cv-today-hours">{{ implode(' · ', $chamberHours) }}</span>
                <span class="cv-go" aria-hidden="true"><x-ui-icon name="arrow" /></span>
            </a>
        @endif
    </div>
</div>
