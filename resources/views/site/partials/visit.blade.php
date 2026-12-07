{{-- Homepage "What to expect at the chamber": the four steps (numbered, two by two) beside an
     orbit, a round picture in a brass ring with a numbered node per step. site.js walks the
     active step round the ring, swapping the picture and lighting up the matching step. Step
     one's picture is a serial ticket with the real chamber and hours; the others are bundled
     photos from public/assets/img/visit/. The text is in lang/{en,bn}/site.php under "visit". --}}
@php
    use Illuminate\Support\Str;

    $steps = __('site.visit.steps');
    // Pictures for steps two to four (file, width, height); step one is the ticket.
    $photos = [
        ['consultation', 1200, 675],
        ['examination', 1200, 800],
        ['plan', 1200, 670],
    ];
    $pad = fn (int $n) => local_digits(str_pad((string) $n, 2, '0', STR_PAD_LEFT));
@endphp
<section class="expect" id="what-to-expect">
    <div class="container ex-grid">
        <div class="ex-copy">
            <div class="section-head on-dark" data-reveal>
                <p class="eyebrow"><span class="breath-dot"></span><span>{{ __('site.visit.eyebrow') }}</span></p>
                <h2>{{ __('site.visit.title') }}</h2>
                <p class="lead">{{ __('site.visit.lead') }}</p>
            </div>

            <ol class="ex-steps" data-stagger>
                @foreach ($steps as $i => $step)
                    <li @class(['ex-step', 'is-on' => $i === 0])>
                        <span class="ex-top" aria-hidden="true"><span class="ex-num">{{ $pad($i + 1) }}</span><span class="ex-bar"></span></span>
                        <h3>{{ $step['title'] }}</h3>
                        <p>{{ $step['text'] }}</p>
                    </li>
                @endforeach
            </ol>

            <div class="cta-row" data-reveal>
                <a class="btn btn-green" href="{{ localized_route('appointment') }}#serial-form"><span>{{ __('site.appointment.title') }}</span><x-ui-icon name="arrow" /></a>
                <a class="ex-link" href="{{ localized_route('gallery') }}"><span>{{ __('site.visit.gallery') }}</span><x-ui-icon name="arrow" /></a>
            </div>
        </div>

        <div class="ex-orbit" data-orbit aria-hidden="true">
            <span class="ex-ring"></span>
            <span class="ex-arc"></span>
            <span class="ex-inner"></span>
            <div class="ex-photo">
                <div class="ex-layer is-ticket is-on">
                    <div class="ex-ticket">
                        <span class="ex-ticket-label">{{ __('site.visit.ticket') }}</span>
                        <strong class="ex-ticket-no" data-count="12">{{ local_digits('12') }}</strong>
                        <span class="ex-ticket-rule"></span>
                        <span class="ex-ticket-doc">{{ $doctor->fullName() }}</span>
                        @if ($mainChamber)<span class="ex-ticket-meta">{{ Str::before($mainChamber->name, ' —') }}</span>@endif
                        @if ($chamberHours)<span class="ex-ticket-meta">{{ implode(' · ', $chamberHours) }}</span>@endif
                        <span class="ex-stamp"><x-ui-icon name="check" /><span>{{ __('site.visit.confirmed') }}</span></span>
                    </div>
                </div>
                @foreach ($photos as [$file, $width, $height])
                    <div class="ex-layer"><img src="{{ asset('assets/img/visit/'.$file.'.webp') }}" width="{{ $width }}" height="{{ $height }}" alt="" loading="lazy" decoding="async"></div>
                @endforeach
            </div>
            <span class="ex-head"></span>
            @foreach ($steps as $i => $step)
                <span @class(['ex-node', 'ex-n'.($i + 1), 'is-on' => $i === 0]) style="--i: {{ $i }}">{{ $pad($i + 1) }}<small>{{ $step['kicker'] }}</small></span>
            @endforeach
        </div>
    </div>
</section>
