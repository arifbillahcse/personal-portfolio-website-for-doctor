{{-- "Call for serial & appointment": the mobile serial numbers large, the landlines as a row of
     chips under them. Every number is its own tel: link. Shown on the night booking panel. --}}
@php use App\Support\BangladeshPhone; @endphp
@if ($phones || $landlines)
    <div class="callbox" data-reveal style="--d:.15s">
        <p class="callbox-title"><x-ui-icon name="phone" /><span>{{ __('site.call.title') }}</span></p>
        @if ($phones)
            <ul class="callbox-mobiles" aria-label="{{ __('site.call.mobile') }}">
                @foreach ($phones as $phone)
                    <li><a href="tel:{{ BangladeshPhone::toE164($phone) }}">{{ BangladeshPhone::format($phone, $locale) }}</a></li>
                @endforeach
            </ul>
        @endif
        @if ($landlines)
            <div class="callbox-land">
                <span class="callbox-label" id="callbox-land-label">{{ __('site.call.landline') }}</span>
                <ul aria-labelledby="callbox-land-label">
                    @foreach ($landlines as $phone)
                        <li><a href="tel:{{ BangladeshPhone::toE164($phone) }}">{{ BangladeshPhone::formatLandline($phone, $locale) }}</a></li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
@endif
