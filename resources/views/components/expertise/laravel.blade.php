{{-- Laravel: the mark assembles edge by edge, then a warm glint sweeps through it. --}}
<div class="expertise-animation-container absolute inset-0 text-blh-orange" data-type="laravel">
    <svg viewBox="0 0 160 160" class="size-full overflow-visible" fill="none" stroke-linecap="round" stroke-linejoin="round">
        <defs>
            <pattern id="lv-dots" width="13.5" height="12" patternUnits="userSpaceOnUse">
                <circle cx="6.75" cy="6" r="0.9" fill="currentColor"/>
            </pattern>
            <radialGradient id="lv-fade">
                <stop offset="0.2" stop-color="white" stop-opacity="0.5"/>
                <stop offset="1" stop-color="white" stop-opacity="0"/>
            </radialGradient>
            <mask id="lv-mask"><rect width="160" height="160" fill="url(#lv-fade)"/></mask>
        </defs>

        <rect width="160" height="160" fill="url(#lv-dots)" mask="url(#lv-mask)" class="opacity-60"/>

        @php
            /** @var array<int, array{0: float, 1: float, 2: float, 3: float}> $edges */
            $edges = [
                [27.0, 39.0, 48.6, 27.0], [27.0, 39.0, 27.0, 111.0], [27.0, 39.0, 48.6, 51.0], [27.0, 111.0, 70.2, 135.0],
                [48.6, 27.0, 70.2, 39.0], [48.6, 51.0, 70.2, 39.0], [48.6, 99.0, 48.6, 51.0], [91.8, 75.0, 48.6, 99.0],
                [48.6, 99.0, 70.2, 111.0], [70.2, 39.0, 70.2, 87.0], [113.4, 87.0, 70.2, 111.0], [113.4, 111.0, 70.2, 135.0],
                [70.2, 135.0, 70.2, 111.0], [113.4, 39.0, 91.8, 51.0], [91.8, 51.0, 91.8, 75.0], [91.8, 51.0, 113.4, 63.0],
                [91.8, 75.0, 113.4, 87.0], [135.0, 51.0, 113.4, 39.0], [135.0, 51.0, 113.4, 63.0], [113.4, 87.0, 113.4, 63.0],
                [135.0, 75.0, 113.4, 87.0], [113.4, 87.0, 113.4, 111.0], [135.0, 51.0, 135.0, 75.0],
            ];
        @endphp

        <g class="opacity-20" stroke="currentColor" stroke-width="1.5">
            @foreach ($edges as [$x1, $y1, $x2, $y2])
                <line x1="{{ $x1 }}" y1="{{ $y1 }}" x2="{{ $x2 }}" y2="{{ $y2 }}"/>
            @endforeach
        </g>
        <g stroke="currentColor" stroke-width="1.75">
            @foreach ($edges as [$x1, $y1, $x2, $y2])
                <line class="lv-edge" x1="{{ $x1 }}" y1="{{ $y1 }}" x2="{{ $x2 }}" y2="{{ $y2 }}" pathLength="1"/>
            @endforeach
        </g>
        <g class="text-amber-500 dark:text-pale-night-yellow" stroke="currentColor" stroke-width="2.25">
            @foreach ($edges as [$x1, $y1, $x2, $y2])
                <line class="lv-glint" x1="{{ $x1 }}" y1="{{ $y1 }}" x2="{{ $x2 }}" y2="{{ $y2 }}" opacity="0"/>
            @endforeach
        </g>

        @foreach ([[27, 39], [27, 111], [70.2, 135], [135, 51], [113.4, 111]] as [$cx, $cy])
            <circle class="lv-vertex" cx="{{ $cx }}" cy="{{ $cy }}" r="2.5" fill="currentColor"/>
        @endforeach
    </svg>
</div>
