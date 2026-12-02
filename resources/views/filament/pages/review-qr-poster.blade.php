<x-filament-panels::page>
    @if (! $url)
        <x-filament::section>
            <p>Add the <strong>Google reviews link</strong> first (from the Google Business Profile: Share → "Ask for reviews").</p>
            <p style="margin-top:12px">
                <x-filament::button tag="a" :href="$settingsUrl">Open Contact &amp; links settings</x-filament::button>
            </p>
        </x-filament::section>
    @else
        <div class="no-print" style="display:flex;gap:12px;align-items:center;flex-wrap:wrap">
            <x-filament::button icon="heroicon-o-printer" onclick="window.print()">Print poster (A5)</x-filament::button>
            <span style="color:#5B6B7C;font-size:14px">Place it at the reception desk. Patients scan it with their phone camera.</span>
        </div>

        <div class="qr-poster">
            <header>
                <p class="bn">আপনার অভিজ্ঞতা জানান</p>
                <p class="en">How was your visit?</p>
            </header>
            <div class="qr">{!! $qr !!}</div>
            <p class="step bn">ফোনের ক্যামেরা দিয়ে স্ক্যান করে গুগলে রিভিউ দিন</p>
            <p class="step en">Scan with your phone camera to leave a Google review</p>
            <footer>
                <strong>{{ $nameEn }}</strong>
                @if ($nameBn)<span class="bn">{{ $nameBn }}</span>@endif
            </footer>
        </div>
    @endif

    <style>
        .qr-poster { width: 148mm; min-height: 200mm; margin: 24px auto 0; padding: 0 0 14mm; background: #fff; color: #14263A; border-radius: 16px; overflow: hidden; box-shadow: 0 20px 50px -20px rgba(8,61,115,.35); text-align: center; font-family: Inter, "Hind Siliguri", system-ui, sans-serif; }
        .qr-poster header { background: #083D73; color: #fff; padding: 12mm 10mm 10mm; }
        .qr-poster header .bn { font-family: "Hind Siliguri", sans-serif; font-size: 26px; font-weight: 700; margin: 0; }
        .qr-poster header .en { font-size: 18px; opacity: .85; margin: 4px 0 0; }
        .qr-poster .qr { width: 92mm; margin: 10mm auto 6mm; }
        .qr-poster .qr svg { width: 100%; height: auto; display: block; }
        .qr-poster .step { margin: 4px 12mm; font-size: 16px; }
        .qr-poster .step.bn { font-family: "Hind Siliguri", sans-serif; font-size: 18px; font-weight: 600; color: #127F3A; }
        .qr-poster footer { margin-top: 10mm; padding-top: 6mm; border-top: 1px solid #D6E2EC; margin-inline: 12mm; display: grid; gap: 2px; }
        .qr-poster footer strong { color: #083D73; font-size: 16px; }
        .qr-poster footer .bn { font-family: "Hind Siliguri", sans-serif; color: #5B6B7C; }
        @media print {
            @page { size: A5; margin: 0; }
            body * { visibility: hidden !important; }
            .qr-poster, .qr-poster * { visibility: visible !important; }
            .qr-poster { position: fixed; inset: 0; margin: 0; width: 148mm; box-shadow: none; border-radius: 0; }
            .no-print { display: none !important; }
        }
    </style>
</x-filament-panels::page>
