@props(['name' => 'lungs'])
{{-- Line icons for services. Keys match App\Models\Service::ICONS. --}}
<svg viewBox="0 0 24 24" aria-hidden="true" {{ $attributes }}>
    @switch($name)
        @case('virus')
            <circle cx="12" cy="12" r="5"/><path d="M12 3v2.5M12 18.5V21M3 12h2.5M18.5 12H21M5.6 5.6l1.8 1.8M16.6 16.6l1.8 1.8M5.6 18.4l1.8-1.8M16.6 7.4l1.8-1.8"/><circle cx="10.5" cy="11" r=".6"/><circle cx="13.6" cy="13.4" r=".6"/>
            @break
        @case('bacteria')
            <path d="M5.5 15.8l7.8-7.8a2.6 2.6 0 0 1 3.7 3.7l-7.8 7.8a2.6 2.6 0 0 1-3.7-3.7z"/><path d="M14.5 4.5l3.5-1M19.5 9l1.5-2.5"/><circle cx="10" cy="14" r=".6"/><circle cx="12.8" cy="11.2" r=".6"/>
            @break
        @case('cough')
            <path d="M4 12h.5"/><path d="M8 9a4.2 4.2 0 0 1 0 6"/><path d="M11.5 6.5a7.8 7.8 0 0 1 0 11"/><path d="M15 4a11.5 11.5 0 0 1 0 16"/><path d="M18.5 7.5a8 8 0 0 1 0 9"/>
            @break
        @case('airflow')
            <path d="M3 8.5h10.5a3 3 0 1 0-3-3"/><path d="M3 12.5h15a3 3 0 1 1-3 3"/><path d="M3 16.5h7"/>
            @break
        @case('bronchi')
            <path d="M12 3v6"/><path d="M12 9l-5 4.5M12 9l5 4.5"/><path d="M7 13.5L5 20M7 13.5l2.5 6M17 13.5l-2.5 6M17 13.5l2 6.5"/>
            @break
        @case('allergy')
            <circle cx="12" cy="6.5" r="2.6"/><circle cx="17.5" cy="12" r="2.6"/><circle cx="12" cy="17.5" r="2.6"/><circle cx="6.5" cy="12" r="2.6"/><circle cx="12" cy="12" r="1.4"/>
            @break
        @case('droplet')
            <path d="M12 3.5c3 4 6 7.4 6 10.5a6 6 0 0 1-12 0c0-3.1 3-6.5 6-10.5z"/><path d="M8.6 14.6c1.1.8 2.3.8 3.4 0s2.3-.8 3.4 0"/>
            @break
        @case('clock')
            <circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/>
            @break
        @case('thermometer')
            <path d="M10 4.5a2 2 0 0 1 4 0v9a4 4 0 1 1-4 0z"/><path d="M12 9v7"/>
            @break
        @default
            <path d="M12 3.5v6.5"/><path d="M12 10c-.8 1.4-2.2 2-3.6 2.4"/><path d="M12 10c.8 1.4 2.2 2 3.6 2.4"/><path d="M9.2 6.6C6.4 6.2 4 9.6 4 14.3c0 2.9 1 5.2 3.3 5.2 1.9 0 2.8-1.4 2.8-3.3V9.6"/><path d="M14.8 6.6c2.8-.4 5.2 3 5.2 7.7 0 2.9-1 5.2-3.3 5.2-1.9 0-2.8-1.4-2.8-3.3V9.6"/>
    @endswitch
</svg>
