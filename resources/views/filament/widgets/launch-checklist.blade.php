<x-filament-widgets::widget>
    <x-filament::section>
        <x-slot name="heading">Before launch — {{ $done }} of {{ $total }} done</x-slot>
        <x-slot name="description">Content and settings to finish. Server checks: <code>php artisan site:check</code>.</x-slot>

        <ul class="lc-list">
            @foreach ($items as $item)
                <li @class(['is-done' => $item['done']])>
                    <span class="lc-mark" aria-hidden="true">{{ $item['done'] ? '✓' : '•' }}</span>
                    <div>
                        @if ($item['done'])
                            <span class="lc-label">{{ $item['label'] }}</span>
                        @else
                            <a class="lc-label" href="{{ $item['url'] }}">{{ $item['label'] }}</a>
                            <span class="lc-hint">{{ $item['hint'] }}</span>
                        @endif
                    </div>
                </li>
            @endforeach
        </ul>
    </x-filament::section>

    <style>
        .lc-list { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 10px 24px; }
        .lc-list li { display: flex; gap: 10px; align-items: flex-start; }
        .lc-mark { width: 22px; height: 22px; flex: none; display: grid; place-items: center; border-radius: 50%; background: #FFF4D6; color: #9A6B00; font-weight: 700; }
        .lc-list li.is-done .lc-mark { background: #E7F6EC; color: #127F3A; }
        .lc-label { font-weight: 600; color: #083D73; }
        a.lc-label { text-decoration: underline; text-underline-offset: 3px; }
        .lc-list li.is-done .lc-label { color: #8A99A8; font-weight: 500; text-decoration: line-through; }
        .lc-hint { display: block; font-size: 13px; color: #5B6B7C; }
    </style>
</x-filament-widgets::widget>
