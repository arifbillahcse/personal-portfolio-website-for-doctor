{{-- Serial request section. Params: $chambers, $asPage (optional: the section is the whole /appointment page) --}}
@php
    use App\Support\BangladeshPhone;
    $done = session('appointment');
    $today = now(config('site.timezone'));
    $field = fn (string $name) => $errors->has($name) ? 'field has-error' : 'field';
    $asPage ??= false;
    // On its own page the heading and form are above the fold: show them at once, no scroll reveal.
    $reveal = $asPage ? '' : 'data-reveal';
@endphp
<section @class(['appointment', 'is-page' => $asPage]) id="request">
    <svg class="airflow light" viewBox="0 0 1440 640" preserveAspectRatio="none" aria-hidden="true">
        <path d="M-60 520 C 300 450, 560 620, 900 500 S 1320 380, 1520 440"/>
        <path d="M-60 120 C 240 200, 560 40, 900 130 S 1280 240, 1520 150"/>
        <path class="streak" pathLength="1000" d="M-60 520 C 300 450, 560 620, 900 500 S 1320 380, 1520 440"/>
    </svg>
    <div class="container appt-grid">
        <div class="appt-copy">
            <div class="section-head on-dark" {!! $reveal !!}>
                @if ($asPage)
                    <ol class="breadcrumb">
                        <li><a href="{{ localized_route('home') }}">{{ __('site.home') }}</a></li>
                        <li><span aria-current="page">{{ __('site.appointment.eyebrow') }}</span></li>
                    </ol>
                    <h1>{{ __('site.appointment.title') }}</h1>
                @else
                    <p class="eyebrow"><span class="breath-dot"></span><span>{{ __('site.appointment.eyebrow') }}</span></p>
                    <h2>{{ __('site.appointment.title') }}</h2>
                @endif
                <p class="lead">{{ __('site.appointment.lead') }}</p>
                @if ($asPage && ! empty($chamberHours))
                    <p class="appt-hours"><x-ui-icon name="clock" /><span>{{ implode(' · ', $chamberHours) }}</span></p>
                @endif
            </div>

            @if ($phones)
                <div class="appt-phones" data-reveal style="--d:.15s">
                    <span>{{ __('site.appointment.or_call') }}</span>
                    @foreach ($phones as $phone)
                        <a href="tel:{{ BangladeshPhone::toE164($phone) }}">{{ BangladeshPhone::format($phone, $locale) }}</a>
                    @endforeach
                </div>
            @endif

            <p class="emergency" data-reveal style="--d:.25s">
                <x-ui-icon name="warning" />
                <span>{!! __('site.appointment.emergency', ['number' => e(local_digits($general->emergency_number))]) !!}</span>
            </p>
        </div>

        <div class="form-card" {!! $reveal !!} style="--d:.1s">
            @if ($done)
                <div class="form-success" data-success tabindex="-1" role="status">
                    <svg viewBox="0 0 52 52" aria-hidden="true"><circle cx="26" cy="26" r="24"/><path d="M15 27l7 7 15-16"/></svg>
                    <h3>{{ __('site.appointment.success_title') }}</h3>
                    <p>{!! __('site.appointment.success_text', [
                        'reference' => '<strong>'.e($done['reference']).'</strong>',
                        'phone' => '<strong>'.e(BangladeshPhone::format((string) $done['phone'], $locale)).'</strong>',
                    ]) !!}</p>
                    <p class="muted" style="font-size:14px">{{ __('site.serial_status.save_reference') }}</p>
                    <div class="cta-row" style="justify-content:center">
                        <a class="btn btn-blue" href="{{ localized_route('serial-status', ['ref' => $done['reference']]) }}">{{ __('site.serial_status.check_link') }}</a>
                        <a class="btn btn-ghost" href="{{ localized_route('appointment') }}#request">{{ __('site.appointment.send_another') }}</a>
                    </div>
                </div>
            @else
                <form class="appt-form" method="post" action="{{ localized_route('appointment.store') }}" novalidate data-form>
                    @csrf
                    @error('form')<p class="form-alert" role="alert">{{ $message }}</p>@enderror

                    {{-- Honeypot: hidden from people, tempting for bots. --}}
                    <div class="hp-field" aria-hidden="true">
                        <label for="f-website">{{ __('site.form.website') }}</label>
                        <input id="f-website" name="website" type="text" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="{{ $field('patient_name') }} full">
                        <label for="f-name">{{ __('site.form.name') }}</label>
                        <input id="f-name" name="patient_name" type="text" autocomplete="name" required maxlength="120" value="{{ old('patient_name') }}" @error('patient_name') aria-invalid="true" aria-describedby="e-name" @enderror>
                        <small class="err" id="e-name" data-err="patient_name">@error('patient_name'){{ $message }}@enderror</small>
                    </div>
                    <div class="{{ $field('phone') }}">
                        <label for="f-phone">{{ __('site.form.phone') }}</label>
                        <input id="f-phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" placeholder="01XXXXXXXXX" required value="{{ old('phone') }}" @error('phone') aria-invalid="true" aria-describedby="e-phone" @enderror>
                        <small class="err" id="e-phone" data-err="phone">@error('phone'){{ $message }}@enderror</small>
                    </div>
                    <div class="{{ $field('age') }}">
                        <label for="f-age">{{ __('site.form.age') }}</label>
                        <input id="f-age" name="age" type="text" inputmode="numeric" maxlength="3" value="{{ old('age') }}">
                        <small class="err" data-err="age">@error('age'){{ $message }}@enderror</small>
                    </div>
                    <div class="field">
                        <label for="f-gender">{{ __('site.form.gender') }}</label>
                        <select id="f-gender" name="gender">
                            <option value="">{{ __('site.form.select') }}</option>
                            @foreach (['male', 'female', 'other'] as $g)
                                <option value="{{ $g }}" @selected(old('gender') === $g)>{{ __('site.form.'.$g) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="{{ $field('preferred_date') }}">
                        <label for="f-date">{{ __('site.form.date') }}</label>
                        <input id="f-date" name="preferred_date" type="date" required value="{{ old('preferred_date') }}"
                               min="{{ $today->toDateString() }}" max="{{ $today->copy()->addDays(config('site.appointments.max_days_ahead'))->toDateString() }}"
                               @error('preferred_date') aria-invalid="true" aria-describedby="e-date" @enderror>
                        <small class="err" id="e-date" data-err="preferred_date">@error('preferred_date'){{ $message }}@enderror</small>
                    </div>
                    @if ($chambers->count() > 1)
                        <div class="field full">
                            <label for="f-chamber">{{ __('site.form.chamber') }}</label>
                            <select id="f-chamber" name="chamber_id">
                                @foreach ($chambers as $c)
                                    <option value="{{ $c->id }}" @selected((int) old('chamber_id') === $c->id)>{{ $c->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                    <fieldset class="field full segmented">
                        <legend>{{ __('site.form.type') }}</legend>
                        <label><input type="radio" name="visit_type" value="new" @checked(old('visit_type', 'new') === 'new')><span>{{ __('site.form.new') }}</span></label>
                        <label><input type="radio" name="visit_type" value="follow_up" @checked(old('visit_type') === 'follow_up')><span>{{ __('site.form.follow_up') }}</span></label>
                    </fieldset>
                    <div class="{{ $field('problem') }} full">
                        <label for="f-problem">{{ __('site.form.problem') }}</label>
                        <textarea id="f-problem" name="problem" rows="3" maxlength="1000" placeholder="{{ __('site.form.problem_placeholder') }}">{{ old('problem') }}</textarea>
                        <small class="err" data-err="problem">@error('problem'){{ $message }}@enderror</small>
                    </div>
                    @if (\App\Rules\Turnstile::enabled())
                        <div class="{{ $field('cf-turnstile-response') }} full">
                            <div class="cf-turnstile" data-sitekey="{{ config('services.turnstile.site_key') }}" data-language="{{ $locale === 'bn' ? 'bn' : 'en' }}" data-theme="light"></div>
                            <small class="err">@error('cf-turnstile-response'){{ $message }}@enderror</small>
                        </div>
                        @push('head')
                            <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
                        @endpush
                    @endif
                    <div class="field full form-foot">
                        <button class="btn btn-green btn-lg magnetic" type="submit">
                            <span>{{ __('site.form.submit') }}</span><x-ui-icon name="arrow" />
                        </button>
                        <small>{{ __('site.appointment.note') }}</small>
                    </div>
                </form>
            @endif
        </div>
    </div>
</section>
