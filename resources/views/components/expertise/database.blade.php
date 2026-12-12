{{-- Data layer: queries check the Redis cache first; misses fall through and an index scan walks the table. --}}
<div class="expertise-animation-container absolute inset-0 text-amber-600 dark:text-pale-night-yellow" data-type="database">
    <svg viewBox="0 0 160 160" class="size-full overflow-visible" fill="none" stroke-linecap="round" stroke-linejoin="round">
        <path d="M20 46v80a42 11 0 0 0 84 0V46" fill="currentColor" fill-opacity="0.06"/>
        <g stroke="currentColor" stroke-width="1.5">
            <ellipse cx="62" cy="46" rx="42" ry="11" fill="currentColor" fill-opacity="0.1"/>
            <path d="M20 46v80a42 11 0 0 0 84 0V46"/>
        </g>
        <g stroke="currentColor" stroke-width="1.5" class="opacity-35">
            <path d="M20 72a42 11 0 0 0 84 0"/>
            <path d="M20 99a42 11 0 0 0 84 0"/>
        </g>
        <g stroke="currentColor" stroke-width="2.25">
            <path class="db-band" d="M20 72a42 11 0 0 0 84 0" opacity="0"/>
            <path class="db-band" d="M20 99a42 11 0 0 0 84 0" opacity="0"/>
            <path class="db-band" d="M20 126a42 11 0 0 0 84 0" opacity="0"/>
        </g>
        <g fill="currentColor">
            @foreach ([[96, 64], [96, 91], [96, 118]] as [$cx, $cy])
                <circle class="db-led" cx="{{ $cx }}" cy="{{ $cy }}" r="1.75" opacity="0.45"/>
            @endforeach
        </g>

        <path class="db-route opacity-30" d="M118 44 C100 26 80 26 64 38" stroke="currentColor" stroke-width="1.25" stroke-dasharray="2 4"/>

        <g class="text-blh-red dark:text-pale-night-red">
            <rect class="db-cache-ring" x="114" y="30" width="38" height="32" rx="10" stroke="currentColor" stroke-width="1.25" opacity="0"/>
            <rect x="118" y="34" width="30" height="24" rx="7" stroke="currentColor" stroke-width="1.5" fill="currentColor" fill-opacity="0.1"/>
            <path d="M126 43l7-3.5 7 3.5-7 3.5zM126 49l7 3.5 7-3.5" stroke="currentColor" stroke-width="1.5"/>
        </g>

        <circle class="db-query text-blh-red dark:text-pale-night-red" cx="133" cy="-4" r="3" fill="currentColor" opacity="0"/>
    </svg>
</div>
