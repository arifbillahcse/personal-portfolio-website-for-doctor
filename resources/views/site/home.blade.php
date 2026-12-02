@extends('layouts.site')

@php
    use App\Support\Bangla;
    use App\Support\BangladeshPhone;
    $bn = app()->getLocale() === 'bn';
@endphp

@section('content')
    {{-- Phase 2 placeholder: proves data + bilingual routing work end to end.
         Phase 3 replaces this view with the approved prototype design. --}}
    <p class="muted">{{ $doctor->specialty }}</p>
    <h1>{{ $doctor->fullName() }}</h1>
    @if ($doctor->short_bio)
        <p>{{ $doctor->short_bio }}</p>
    @endif

    <div>
        @foreach ($qualifications as $q)
            <span class="pill">{{ $q->abbreviation }}</span>
        @endforeach
    </div>

    @foreach ($positions as $position)
        <p><strong>{{ $position->title }}</strong> — {{ $position->institution }}</p>
    @endforeach

    <h2>{{ $bn ? 'যেসব বিষয়ে চিকিৎসা দেওয়া হয়' : 'Conditions treated' }}</h2>
    <ul>
        @foreach ($services as $service)
            <li><strong>{{ $service->title }}</strong> — <span class="muted">{{ $service->summary }}</span></li>
        @endforeach
    </ul>

    @if ($chamber)
        <section class="card">
            <h2>{{ $chamber->name }}</h2>
            <p>{{ $chamber->room }}<br>{{ $chamber->address }}</p>
            @if ($chamber->notes)
                <p class="muted">{{ $chamber->notes }}</p>
            @endif
            @foreach ($chamber->phones as $phone)
                <a href="tel:{{ BangladeshPhone::toE164($phone) }}">{{ BangladeshPhone::format($phone, app()->getLocale()) }}</a>@if (! $loop->last) · @endif
            @endforeach
        </section>
    @endif
@endsection
