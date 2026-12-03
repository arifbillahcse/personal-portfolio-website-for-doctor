<x-filament-panels::page>
    <div class="no-print dsl-toolbar">
        <x-filament::button color="gray" icon="heroicon-o-chevron-left" wire:click="previousDay">Previous day</x-filament::button>
        <input type="date" wire:model.live="date" class="dsl-date" aria-label="Date">
        <x-filament::button color="gray" icon-position="after" icon="heroicon-o-chevron-right" wire:click="nextDay">Next day</x-filament::button>
        <x-filament::button color="gray" wire:click="today">Today</x-filament::button>
        <x-filament::button icon="heroicon-o-printer" onclick="window.print()">Print</x-filament::button>
    </div>

    @if ($pendingCount > 0)
        <div class="no-print dsl-note">
            {{ $pendingCount }} request(s) for this day are still <strong>pending</strong> — confirm them in
            <a href="{{ \App\Filament\Resources\AppointmentRequestResource::getUrl('index') }}">Serial requests</a> to add them here.
        </div>
    @endif

    @if ($patientCancelled->isNotEmpty())
        <div class="no-print dsl-note">
            Cancelled by the patient (reminder SMS link):
            @foreach ($patientCancelled as $c)
                <strong>serial {{ $c->serial_number ?? '—' }}</strong> ({{ $c->reference }}){{ $loop->last ? '.' : ',' }}
            @endforeach
            These serials are free for other patients.
        </div>
    @endif

    <div class="dsl-sheet">
        <header>
            <div>
                <h2>{{ $day->format('l, j F Y') }}</h2>
                <p>{{ $chamber?->getTranslation('name', 'en') }}@if ($chamber?->room) · {{ $chamber->getTranslation('room', 'en') }}@endif</p>
            </div>
            <div class="dsl-meta">
                <strong>{{ $listed->count() }}</strong> patient(s)
                @if ($hours)<br>from {{ \App\Support\TimeLabel::format($hours['opens'], 'en') }} to {{ \App\Support\TimeLabel::format($hours['closes'], 'en') }}@endif
            </div>
        </header>

        @if ($closed)
            <p class="dsl-empty">The chamber is closed on this day ({{ $hoursLabel }}).</p>
        @elseif ($listed->isEmpty())
            <p class="dsl-empty">No confirmed serials for this day yet.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Serial</th>
                        <th>Patient</th>
                        <th>Age / sex</th>
                        <th>Visit</th>
                        <th>Mobile</th>
                        <th>Notes</th>
                        <th class="dsl-check">Seen</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($listed as $r)
                        <tr @class(['is-done' => $r->status === \App\Enums\AppointmentStatus::Completed])>
                            <td class="dsl-serial">{{ $r->serial_number ?? '—' }}</td>
                            <td><strong>{{ $r->patient_name }}</strong><br><span class="dsl-ref">{{ $r->reference }}</span></td>
                            <td>{{ collect([$r->age ? $r->age.' y' : null, $r->gender?->getLabel()])->filter()->implode(' · ') ?: '—' }}</td>
                            <td>{{ $r->visit_type->getLabel() }}</td>
                            <td>{{ \App\Support\BangladeshPhone::format($r->phone) }}</td>
                            <td class="dsl-notes">{{ $r->staff_notes }}</td>
                            <td class="dsl-check">{{ $r->status === \App\Enums\AppointmentStatus::Completed ? '✓' : '' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
        <p class="dsl-footer">Printed {{ now(config('site.timezone'))->format('j M Y, g:i A') }} · Confidential patient information — do not leave unattended.</p>
    </div>

    <style>
        .dsl-toolbar { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; }
        .dsl-date { border: 1px solid #D6E2EC; border-radius: 10px; padding: 7px 10px; font: inherit; background: #fff; color: #14263A; }
        .dsl-note { padding: 10px 14px; border-radius: 12px; background: #FFF7E6; border: 1px solid #F5D38A; color: #5B4300; font-size: 14px; }
        .dsl-note a { text-decoration: underline; }
        .dsl-sheet { background: #fff; color: #14263A; border-radius: 16px; border: 1px solid #D6E2EC; padding: 24px; }
        .dsl-sheet header { display: flex; justify-content: space-between; gap: 16px; align-items: flex-start; border-bottom: 2px solid #083D73; padding-bottom: 12px; margin-bottom: 12px; }
        .dsl-sheet h2 { font-size: 22px; font-weight: 700; color: #083D73; margin: 0; }
        .dsl-sheet header p { color: #5B6B7C; margin: 4px 0 0; font-size: 14px; }
        .dsl-meta { text-align: right; font-size: 14px; color: #5B6B7C; }
        .dsl-meta strong { font-size: 24px; color: #083D73; }
        .dsl-sheet table { width: 100%; border-collapse: collapse; font-size: 14px; }
        .dsl-sheet th { text-align: left; font-size: 12px; text-transform: uppercase; letter-spacing: .05em; color: #5B6B7C; border-bottom: 1px solid #D6E2EC; padding: 8px 6px; }
        .dsl-sheet td { border-bottom: 1px solid #EEF2F6; padding: 10px 6px; vertical-align: top; }
        .dsl-serial { font-size: 22px; font-weight: 700; color: #083D73; width: 60px; }
        .dsl-ref { font-size: 11px; color: #8A99A8; font-family: ui-monospace, monospace; }
        .dsl-notes { color: #5B6B7C; max-width: 220px; }
        .dsl-check { width: 56px; text-align: center; }
        td.dsl-check { border: 1px solid #D6E2EC; font-size: 18px; color: #127F3A; }
        tr.is-done td { color: #8A99A8; }
        .dsl-empty { padding: 28px 0; text-align: center; color: #5B6B7C; }
        .dsl-footer { margin-top: 16px; font-size: 11px; color: #8A99A8; }
        @media print {
            @page { size: A4; margin: 12mm; }
            body * { visibility: hidden !important; }
            .dsl-sheet, .dsl-sheet * { visibility: visible !important; }
            .dsl-sheet { position: absolute; inset: 0; border: 0; padding: 0; border-radius: 0; }
            .no-print { display: none !important; }
        }
    </style>
</x-filament-panels::page>
