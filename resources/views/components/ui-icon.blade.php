@props(['name'])
{{-- Small UI icons (stroke). --}}
<svg viewBox="0 0 24 24" aria-hidden="true" {{ $attributes }}>
    @switch($name)
        @case('pin')<path d="M12 21s-6.5-5.6-6.5-11a6.5 6.5 0 0 1 13 0c0 5.4-6.5 11-6.5 11z"/><circle cx="12" cy="10" r="2.3"/>@break
        @case('phone')<path d="M5 4h3.5l1.7 4.3-2.2 1.4a11 11 0 0 0 5.3 5.3l1.4-2.2L19 14.5V18a2 2 0 0 1-2 2A14 14 0 0 1 3 6a2 2 0 0 1 2-2z"/>@break
        @case('camera')<path d="M3.5 8.5h3.2L8.4 6h7.2l1.7 2.5h3.2v11h-17z"/><circle cx="12" cy="13.6" r="3.6"/>@break
        @case('arrow')<path d="M5 12h14M13 6l6 6-6 6"/>@break
        @case('calendar')<rect x="3.5" y="5" width="17" height="15" rx="2.5"/><path d="M3.5 10h17M8 3v4M16 3v4"/>@break
        @case('clock')<circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/>@break
        @case('building')<path d="M3 21h18"/><path d="M5 21V9l7-5 7 5v12"/><path d="M10 21v-5h4v5"/><path d="M12 8.5v3M10.5 10h3"/>@break
        @case('cap')<path d="M4 10l8-5 8 5-8 5-8-5z"/><path d="M7 12v4.5c1.5 1.3 3.2 2 5 2s3.5-.7 5-2V12"/>@break
        @case('warning')<path d="M12 3.5l9.5 16.5h-19z"/><path d="M12 10v4.5M12 17.2v.1"/>@break
        @case('whatsapp')<path d="M4 20l1.3-4A8.5 8.5 0 1 1 8.2 19z"/><path d="M9 8.5c0 3.5 2.8 6.5 6.5 6.5l1-1.6-2-1-1 .9c-1.3-.5-2.3-1.5-2.8-2.8l.9-1-1-2z"/>@break
        @case('star')<path d="M12 3.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8L12 16.9l-5.2 2.7 1-5.8L3.5 9.7l5.9-.9z"/>@break
        @case('globe')<circle cx="12" cy="12" r="8.5"/><path d="M3.5 12h17M12 3.5c2.4 2.4 3.5 5.4 3.5 8.5s-1.1 6.1-3.5 8.5c-2.4-2.4-3.5-5.4-3.5-8.5S9.6 5.9 12 3.5z"/>@break
        @case('play')<rect x="3" y="5.5" width="18" height="13" rx="3.5"/><path d="M10.5 9.5v5l4-2.5z"/>@break
        @case('check')<circle cx="12" cy="12" r="8.5"/><path d="M8.5 12.2l2.4 2.4 4.6-4.8"/>@break
        @case('lungs')<path d="M12 3.5v6.5"/><path d="M12 10c-.8 1.4-2.2 2-3.6 2.4"/><path d="M12 10c.8 1.4 2.2 2 3.6 2.4"/><path d="M9.2 6.6C6.4 6.2 4 9.6 4 14.3c0 2.9 1 5.2 3.3 5.2 1.9 0 2.8-1.4 2.8-3.3V9.6"/><path d="M14.8 6.6c2.8-.4 5.2 3 5.2 7.7 0 2.9-1 5.2-3.3 5.2-1.9 0-2.8-1.4-2.8-3.3V9.6"/>@break
    @endswitch
</svg>
