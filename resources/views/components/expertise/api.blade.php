{{-- API: requests travel client → gateway → service, the gateway authorizes, responses ride back.
     The moving dots carry a real cx and cy: switching areas reverts the scene, and GSAP restores
     whatever was there, which was an empty value Chrome logged as an error. --}}
<div class="expertise-animation-container absolute inset-0 text-blue-600 dark:text-pale-night-blue" data-type="api">
    <svg viewBox="0 0 160 160" class="size-full overflow-visible" fill="none" stroke-linecap="round" stroke-linejoin="round">
        <g class="opacity-25" stroke="currentColor" stroke-width="1.25">
            @foreach ([40, 80, 120] as $y)
                <path class="api-in" d="M25 {{ $y }} C46 {{ $y }} 42 80 62 80"/>
            @endforeach
        </g>
        <g class="text-cyan-600 opacity-30 dark:text-pale-night-teal" stroke="currentColor" stroke-width="1.25">
            @foreach ([40, 80, 120] as $y)
                <path class="api-out" d="M98 80 C118 80 112 {{ $y }} 130 {{ $y }}"/>
            @endforeach
        </g>

        @foreach ([40, 80, 120] as $y)
            <g class="api-client">
                <circle cx="20" cy="{{ $y }}" r="5.5" stroke="currentColor" stroke-width="1.5" fill="var(--color-pale-night-white)" class="dark:fill-pale-night-black"/>
                <circle cx="20" cy="{{ $y }}" r="1.75" fill="currentColor"/>
            </g>
        @endforeach

        @foreach ([40, 80, 120] as $y)
            <g class="api-service text-cyan-600 dark:text-pale-night-teal">
                <rect x="130" y="{{ $y - 8 }}" width="20" height="16" rx="4.5" stroke="currentColor" stroke-width="1.5" fill="currentColor" fill-opacity="0.08"/>
                <line x1="135" y1="{{ $y }}" x2="145" y2="{{ $y }}" stroke="currentColor" stroke-width="1.5" class="opacity-60"/>
            </g>
        @endforeach

        <g class="text-purple-600 dark:text-pale-night-purple">
            <rect class="api-gateway-ring" x="58" y="58" width="44" height="44" rx="13" stroke="currentColor" stroke-width="1.25" opacity="0"/>
            <rect x="62" y="62" width="36" height="36" rx="10" stroke="currentColor" stroke-width="1.5" fill="currentColor" fill-opacity="0.1"/>
            <path class="api-lock" d="M74 80h12v9a2 2 0 0 1-2 2h-8a2 2 0 0 1-2-2zM76.5 80v-3.5a3.5 3.5 0 0 1 7 0V80" stroke="currentColor" stroke-width="1.5"/>
        </g>

        <circle class="api-packet" cx="25" cy="80" r="3" fill="currentColor" opacity="0"/>
        <circle class="api-packet" cx="25" cy="80" r="3" fill="currentColor" opacity="0"/>
        <circle class="api-response text-cyan-600 dark:text-pale-night-teal" cx="130" cy="80" r="3" fill="currentColor" opacity="0"/>
        <circle class="api-response text-cyan-600 dark:text-pale-night-teal" cx="130" cy="80" r="3" fill="currentColor" opacity="0"/>
    </svg>
</div>
