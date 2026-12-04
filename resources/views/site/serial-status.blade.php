@extends('layouts.site')

@section('title', __('site.serial_status.title'))
@section('noindex', '1')

@php
    use App\Enums\AppointmentStatus;
    use App\Support\TimeLabel;

    $result ??= null;
    $notFound ??= false;
    $field = fn (string $name) => $errors->has($name) ? 'field has-error' : 'field';

    if ($result) {
        $status = $result->status;
        $message = match ($status) {
            AppointmentStatus::Pending => __('site.serial_status.pending'),
            AppointmentStatus::Confirmed => __('site.serial_status.confirmed', ['serial' => local_digits((string) $result->serial_number)]),
            AppointmentStatus::Completed => __('site.serial_status.completed'),
            default => __('site.serial_status.closed'),
        };
        $hours = $result->chamber?->hoursFor($result->preferred_date->dayOfWeek);
    }
@endphp

@section('content')
    @include('site.partials.page-hero', [
        'title' => __('site.serial_status.title'),
        'lead' => __('site.serial_status.lead'),
        'crumbs' => [__('site.serial_status.title') => null],
    ])

    <section class="page-section alt">
        <div class="container" style="max-width:720px">
            @if ($result)
                <div class="status-card status-{{ $status->value }}" role="status" tabindex="-1" data-focus>
                    <p class="status-message">{{ $message }}</p>
                    <dl class="status-facts">
                        <div><dt>{{ __('site.serial_status.status') }}</dt><dd>{{ __('site.status_labels.'.$status->value) }}</dd></div>
                        @if ($status === AppointmentStatus::Confirmed && $result->serial_number)
                            <div class="big"><dt>{{ __('site.serial_status.serial') }}</dt><dd>{{ local_digits((string) $result->serial_number) }}</dd></div>
                        @endif
                        <div><dt>{{ __('site.serial_status.date') }}</dt><dd>{{ local_digits($result->preferred_date->locale($locale)->translatedFormat('l, j F Y')) }}</dd></div>
                        @if ($hours)
                            <div><dt>{{ __('site.serial_status.time') }}</dt><dd>{{ __('site.serial_status.from_time', ['time' => TimeLabel::format($hours['opens'])]) }}</dd></div>
                        @endif
                        @if ($result->chamber)
                            <div><dt>{{ __('site.serial_status.chamber') }}</dt><dd>{{ $result->chamber->name }}@if ($result->chamber->room)<br>{{ $result->chamber->room }}@endif</dd></div>
                        @endif
                    </dl>
                    <p class="muted" style="margin-top:12px">{{ $result->reference }}</p>
                </div>
            @endif

            <div class="form-card" style="margin-top:20px">
                @if ($notFound)
                    <p class="form-alert" role="alert">{{ __('site.serial_status.not_found') }}</p>
                @endif
                <form class="appt-form" method="post" action="{{ localized_route('serial-status.lookup') }}" novalidate>
                    @csrf
                    <div class="{{ $field('reference') }} full">
                        <label for="s-ref">{{ __('site.serial_status.reference') }}</label>
                        <input id="s-ref" name="reference" type="text" required autocomplete="off" autocapitalize="characters" spellcheck="false"
                               placeholder="SR-261205-AB12" value="{{ old('reference', $reference) }}" @error('reference') aria-invalid="true" aria-describedby="e-ref" @enderror>
                        <small class="err" id="e-ref">@error('reference'){{ $message }}@enderror</small>
                    </div>
                    <div class="{{ $field('phone') }} full">
                        <label for="s-phone">{{ __('site.form.phone') }}</label>
                        <input id="s-phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" placeholder="01XXXXXXXXX" required
                               value="{{ old('phone') }}" @error('phone') aria-invalid="true" aria-describedby="e-phone" @enderror>
                        <small class="err" id="e-phone">@error('phone'){{ $message }}@enderror</small>
                    </div>
                    <div class="field full form-foot">
                        <button class="btn btn-green btn-lg" type="submit">{{ $result ? __('site.serial_status.another') : __('site.serial_status.submit') }}</button>
                        <a href="{{ localized_route('appointment') }}#serial-form">{{ __('site.cta.book') }}</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
