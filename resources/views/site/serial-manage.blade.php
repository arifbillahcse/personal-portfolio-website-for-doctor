@extends('layouts.site')

@section('title', __('site.serial_manage.title'))
@section('noindex', '1')

@php
    use App\Enums\AppointmentStatus;
    use App\Support\BangladeshPhone;
    use App\Support\TimeLabel;

    $a = $appointment;
    $status = $a->status;
    $hours = $a->chamber?->hoursFor($a->preferred_date->dayOfWeek);
    $day = local_digits($a->preferred_date->locale($locale)->translatedFormat('l, j F'));
    $phone = $general->primary_phone;
    $phoneLink = '<a href="tel:'.e(BangladeshPhone::toE164($phone)).'">'.e(BangladeshPhone::format($phone, $locale)).'</a>';
    $cancellable = $a->isCancellableByPatient();

    $message = match (true) {
        session('cancelled') === true => __('site.serial_manage.cancelled_now'),
        $cancellable => __('site.serial_manage.confirmed', ['serial' => local_digits((string) $a->serial_number)]),
        $status === AppointmentStatus::Cancelled => __('site.serial_manage.cancelled'),
        default => __('site.serial_manage.inactive'),
    };
@endphp

@section('content')
    @include('site.partials.page-hero', [
        'title' => __('site.serial_manage.title'),
        'lead' => __('site.serial_manage.lead'),
        'crumbs' => [__('site.serial_manage.title') => null],
    ])

    <section class="page-section alt">
        <div class="container" style="max-width:720px">
            <div class="status-card status-{{ $cancellable ? 'confirmed' : $status->value }}" role="status" tabindex="-1" @if (session('cancelled') || $errors->any()) data-focus @endif>
                <p class="status-message">{{ $message }}</p>
                <dl class="status-facts">
                    @if ($a->serial_number)
                        <div @if ($cancellable) class="big" @endif><dt>{{ __('site.serial_status.serial') }}</dt><dd>{{ local_digits((string) $a->serial_number) }}</dd></div>
                    @endif
                    <div><dt>{{ __('site.serial_status.status') }}</dt><dd>{{ __('site.status_labels.'.$status->value) }}</dd></div>
                    <div><dt>{{ __('site.serial_status.date') }}</dt><dd>{{ local_digits($a->preferred_date->locale($locale)->translatedFormat('l, j F Y')) }}</dd></div>
                    @if ($hours)
                        <div><dt>{{ __('site.serial_status.time') }}</dt><dd>{{ __('site.serial_status.from_time', ['time' => TimeLabel::format($hours['opens'])]) }}</dd></div>
                    @endif
                    @if ($a->chamber)
                        <div><dt>{{ __('site.serial_status.chamber') }}</dt><dd>{{ $a->chamber->name }}@if ($a->chamber->room)<br>{{ $a->chamber->room }}@endif</dd></div>
                    @endif
                </dl>
                <p class="muted" style="margin-top:12px">{{ $a->reference }}</p>
            </div>

            <div class="form-card" style="margin-top:20px">
                @if ($cancellable)
                    <p>{{ __('site.serial_manage.cant_come') }}</p>
                    <form class="appt-form" method="post" action="{{ localized_route('serial.manage.cancel', ['token' => $a->manage_token]) }}" novalidate style="margin-top:16px">
                        @csrf
                        <div class="field full @error('confirm') has-error @enderror">
                            <label class="check-row">
                                <input type="checkbox" name="confirm" value="1" required @error('confirm') aria-invalid="true" aria-describedby="e-confirm" @enderror>
                                <span>{{ __('site.serial_manage.confirm', ['date' => $day]) }}</span>
                            </label>
                            <small class="err" id="e-confirm">@error('confirm'){{ $message }}@enderror</small>
                        </div>
                        <div class="field full form-foot">
                            <button class="btn btn-outline-danger btn-lg" type="submit">{{ __('site.serial_manage.cancel') }}</button>
                        </div>
                    </form>
                    <p class="muted" style="margin-top:16px">{!! __('site.serial_manage.change', ['phone' => $phoneLink]) !!}</p>
                @else
                    <p>{!! __('site.serial_manage.book_again', ['phone' => $phoneLink]) !!}</p>
                    <p style="margin-top:16px"><a class="btn btn-green" href="{{ localized_route('appointment') }}#serial-form">{{ __('site.cta.book') }}</a></p>
                @endif
            </div>
        </div>
    </section>
@endsection
