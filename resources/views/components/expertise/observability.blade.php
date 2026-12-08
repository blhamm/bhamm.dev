{{-- Observability: the three pillars on one live panel. Metrics scroll, a log stream ticks, a trace waterfall fans out. --}}
@php
    /** Latency samples, periodic over 12 steps so the scroll loops seamlessly. */
    $samples = [18, 22, 19, 24, 21, 17, 20, 34, 23, 19, 21, 18];
    $points = collect(range(0, 24))->map(fn (int $i): string => (20 + $i * 10).','.(72 - $samples[$i % 12]))->implode(' L');
@endphp
<div class="expertise-animation-container absolute inset-0 text-blh-red dark:text-pale-night-red" data-type="observability">
    <svg viewBox="0 0 160 160" class="size-full overflow-visible" fill="none" stroke-linecap="round" stroke-linejoin="round">
        <defs>
            <clipPath id="obs-chart-clip"><rect x="18" y="30" width="124" height="46"/></clipPath>
            <linearGradient id="obs-area" x1="0" x2="0" y1="0" y2="1">
                <stop offset="0" stop-color="currentColor" stop-opacity="0.22"/>
                <stop offset="1" stop-color="currentColor" stop-opacity="0"/>
            </linearGradient>
        </defs>

        <rect x="8" y="16" width="144" height="128" rx="14" stroke="currentColor" stroke-width="1.25" class="text-pale-night-black/15 dark:text-white/12" fill="currentColor" fill-opacity="0.15"/>

        <g class="text-[#5a8a1f] dark:text-pale-night-green">
            <circle class="obs-live-ring" cx="20" cy="26" r="2.5" fill="currentColor" opacity="0.5"/>
            <circle cx="20" cy="26" r="2.5" fill="currentColor"/>
        </g>
        <g class="text-pale-night-black/30 dark:text-white/25" stroke="currentColor" stroke-width="2">
            <line x1="28" y1="26" x2="52" y2="26"/>
        </g>

        <line x1="18" y1="44" x2="142" y2="44" stroke-width="1" stroke-dasharray="2 3" class="text-amber-500 opacity-70 dark:text-pale-night-yellow" stroke="currentColor"/>
        <g clip-path="url(#obs-chart-clip)">
            <g class="obs-series">
                <path d="M{{ $points }} L260,76 L20,76Z" fill="url(#obs-area)"/>
                <path d="M{{ $points }}" stroke="currentColor" stroke-width="1.75"/>
            </g>
        </g>

        <line x1="18" y1="84" x2="142" y2="84" stroke="currentColor" stroke-width="1" class="text-pale-night-black/10 dark:text-white/10"/>

        @php
            /** @var array<int, array{x: int, w: int, class: string}> $spans */
            $spans = [
                ['x' => 18, 'w' => 124, 'class' => 'text-blue-600 dark:text-pale-night-blue'],
                ['x' => 30, 'w' => 54, 'class' => 'text-purple-600 dark:text-pale-night-purple'],
                ['x' => 46, 'w' => 30, 'class' => 'text-cyan-600 dark:text-pale-night-teal'],
                ['x' => 88, 'w' => 46, 'class' => 'text-amber-500 dark:text-pale-night-yellow'],
            ];
        @endphp
        @foreach ($spans as $i => $span)
            <rect class="obs-span {{ $span['class'] }}" x="{{ $span['x'] }}" y="{{ 94 + $i * 12 }}" width="{{ $span['w'] }}" height="7" rx="3.5" fill="currentColor"/>
        @endforeach
    </svg>
</div>
