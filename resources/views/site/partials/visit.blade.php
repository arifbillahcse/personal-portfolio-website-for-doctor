{{-- Homepage "What to expect at the chamber": four steps as large cards that stack as you scroll
     (each sticks under the header a little lower than the one before; the one beneath shrinks
     and dims as the next slides over). Step one shows a serial ticket with the real chamber and
     hours; the others show bundled photos from public/assets/img/visit/. The text is in
     lang/{en,bn}/site.php under "visit". --}}
@php
    use Illuminate\Support\Str;

    $steps = __('site.visit.steps');
    // One visual per step, in order: the ticket, then photos (file, width, height).
    $visuals = [
        'ticket',
        ['consultation', 1200, 675],
        ['examination', 1200, 800],
        ['plan', 1200, 670],
    ];
    $tones = ['paper', 'navy', 'sand', 'night'];
    $pad = fn (int $n) => local_digits(str_pad((string) $n, 2, '0', STR_PAD_LEFT));
@endphp
<section class="expect" id="what-to-expect">
    <div class="container">
        <div class="split-head">
            <div class="section-head on-dark" data-reveal>
                <p class="eyebrow"><span class="breath-dot"></span><span>{{ __('site.visit.eyebrow') }}</span></p>
                <h2>{{ __('site.visit.title') }}</h2>
            </div>
            <div class="expect-side on-dark" data-reveal style="--d:.15s">
                <p class="lead">{{ __('site.visit.lead') }}</p>
                <a class="btn btn-ghost" href="{{ localized_route('gallery') }}"><span>{{ __('site.visit.gallery') }}</span><x-ui-icon name="arrow" /></a>
            </div>
        </div>

        <ol class="vs-list" data-visit>
            @foreach ($steps as $i => $step)
                @php $visual = $visuals[$i] ?? null; @endphp
                <li class="vs-card vs-{{ $tones[$i % count($tones)] }}" style="--i: {{ $i }}">
                    <div class="vs-copy">
                        <p class="vs-count">
                            <span class="vs-num">{{ $pad($i + 1) }}</span>
                            <span class="vs-of"><span class="sr-only">{{ __('site.visit.step') }} {{ local_digits($i + 1) }} </span>/ {{ $pad(count($steps)) }}</span>
                            <span class="vs-kicker">{{ $step['kicker'] }}</span>
                        </p>
                        <h3>{{ $step['title'] }}</h3>
                        <p class="vs-text">{{ $step['text'] }}</p>
                        @if ($step['points'])
                            @if ($step['points_label'] !== '')<p class="vs-label">{{ $step['points_label'] }}</p>@endif
                            <ul class="vs-points">
                                @foreach ($step['points'] as $point)
                                    <li><x-ui-icon name="check" /><span>{{ $point }}</span></li>
                                @endforeach
                            </ul>
                        @endif
                        @if ($visual === 'ticket')
                            <div class="cta-row">
                                <a class="btn btn-green" href="{{ localized_route('appointment') }}#serial-form"><span>{{ __('site.appointment.title') }}</span><x-ui-icon name="arrow" /></a>
                            </div>
                        @endif
                    </div>

                    @if ($visual === 'ticket')
                        <div class="vs-visual is-ticket" aria-hidden="true">
                            <div class="vs-ticket">
                                <span class="vs-ticket-label">{{ __('site.visit.ticket') }}</span>
                                <strong class="vs-ticket-no" data-count="12">{{ local_digits('12') }}</strong>
                                <span class="vs-ticket-rule"></span>
                                <span class="vs-ticket-doc">{{ $doctor->fullName() }}</span>
                                @if ($mainChamber)<span class="vs-ticket-meta">{{ Str::before($mainChamber->name, ' —') }}</span>@endif
                                @if ($chamberHours)<span class="vs-ticket-meta">{{ implode(' · ', $chamberHours) }}</span>@endif
                                <span class="vs-stamp"><x-ui-icon name="check" /><span>{{ __('site.visit.confirmed') }}</span></span>
                            </div>
                        </div>
                    @elseif (is_array($visual))
                        <div class="vs-visual">
                            <img src="{{ asset('assets/img/visit/'.$visual[0].'.webp') }}" width="{{ $visual[1] }}" height="{{ $visual[2] }}" alt="" loading="lazy" decoding="async">
                        </div>
                    @endif
                </li>
            @endforeach
        </ol>
    </div>
</section>
