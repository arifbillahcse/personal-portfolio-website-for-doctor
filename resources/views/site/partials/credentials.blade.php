@php
    $split = fn (string $abbr) => preg_match('/^(.*?)\s*(\(.*\))$/u', $abbr, $m) ? e($m[1]).' <small>'.e($m[2]).'</small>' : e($abbr);
    $openDays = $mainChamber ? count(array_filter(range(0, 6), fn ($d) => $mainChamber->isOpenOn($d))) : 0;
    $stats = array_filter([
        'stat_qualifications' => $qualifications->count(),
        'stat_fellowships' => $fellowships->count(),
        'stat_services' => $services->count(),
        'stat_days' => $openDays,
    ]);
    $highlighted = $positions->where('is_highlighted', true);
@endphp
<section class="creds" id="qualifications">
    <div class="container">
        <div class="creds-head">
            <div class="section-head on-dark" data-reveal>
                <p class="eyebrow"><span class="breath-dot"></span><span>{{ __('site.creds.eyebrow') }}</span></p>
                <h2>{{ __('site.creds.title') }}</h2>
            </div>
            <p class="lead" data-reveal style="--d:.15s">{{ __('site.creds.lead') }}</p>
        </div>

        @if ($stats)
            <dl class="stats" data-stagger>
                @foreach ($stats as $key => $value)
                    <div><dt>{{ __('site.creds.'.$key) }}</dt><dd data-count="{{ $value }}">{{ local_digits($value) }}</dd></div>
                @endforeach
            </dl>
        @endif

        <ol class="cred-index" data-stagger>
            @foreach ($qualifications as $q)
                <li>
                    <span class="ci-num" aria-hidden="true">{{ local_digits(str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT)) }}</span>
                    <span class="ci-abbr">{!! $split($q->abbreviation) !!}</span>
                    <span class="ci-full">{{ $q->title }}</span>
                    <span class="ci-from">{{ collect([__('site.creds.type.'.$q->type->value), $q->location])->filter()->implode(' · ') }}</span>
                </li>
            @endforeach
        </ol>

        @if ($highlighted->isNotEmpty())
            <div class="leadership" data-stagger>
                @foreach ($highlighted as $position)
                    <article>
                        <p class="pos-label">{{ $position->title }}</p>
                        <h3>{{ $position->institution }}</h3>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</section>
