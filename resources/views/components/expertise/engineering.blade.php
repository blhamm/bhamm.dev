{{-- Craft: a feature branch gets its commits and green checks, then merges cleanly back into main. --}}
<div class="expertise-animation-container absolute inset-0 text-purple-600 dark:text-pale-night-purple" data-type="engineering">
    <svg viewBox="0 0 160 160" class="size-full overflow-visible" fill="none" stroke-linecap="round" stroke-linejoin="round">
        <line x1="48" y1="14" x2="48" y2="146" stroke="currentColor" stroke-width="1.5" class="opacity-20"/>
        <line class="eng-main" x1="48" y1="14" x2="48" y2="146" stroke="currentColor" stroke-width="2" pathLength="1"/>

        <g class="text-cyan-600 dark:text-pale-night-teal">
            <path d="M48 42 C48 62 104 52 104 72 V100 C104 120 48 110 48 130" stroke="currentColor" stroke-width="1.5" class="opacity-20"/>
            <path class="eng-branch" d="M48 42 C48 62 104 52 104 72 V100 C104 120 48 110 48 130" stroke="currentColor" stroke-width="2" pathLength="1"/>
        </g>

        @foreach ([[48, 22, 'main'], [48, 42, 'main'], [104, 76, 'branch'], [104, 96, 'branch'], [48, 130, 'merge']] as [$cx, $cy, $kind])
            <g class="eng-commit {{ $kind === 'branch' ? 'text-cyan-600 dark:text-pale-night-teal' : '' }}">
                @if ($kind === 'merge')
                    <circle class="eng-merge-ring" cx="{{ $cx }}" cy="{{ $cy }}" r="7" stroke="currentColor" stroke-width="1.25" opacity="0"/>
                @endif
                <circle cx="{{ $cx }}" cy="{{ $cy }}" r="{{ $kind === 'merge' ? 6 : 5 }}" stroke="currentColor" stroke-width="2" fill="var(--color-pale-night-white)" class="dark:fill-pale-night-black"/>
                @if ($kind === 'merge')
                    <circle cx="{{ $cx }}" cy="{{ $cy }}" r="2.5" fill="currentColor"/>
                @endif
                @if ($kind !== 'branch')
                    <rect x="{{ $cx + 12 }}" y="{{ $cy - 2.5 }}" width="{{ $kind === 'merge' ? 44 : ($cy === 22 ? 30 : 38) }}" height="5" rx="2.5" fill="currentColor" class="opacity-25"/>
                @endif
            </g>
        @endforeach

        @foreach ([76, 96] as $cy)
            <g class="eng-check text-[#5a8a1f] dark:text-pale-night-green">
                <circle cx="126" cy="{{ $cy }}" r="7" fill="currentColor" fill-opacity="0.15"/>
                <path class="eng-check-mark" d="M122.75 {{ $cy + 0.25 }}l2.25 2.25 4-4.5" stroke="currentColor" stroke-width="1.75" pathLength="1"/>
            </g>
        @endforeach
    </svg>
</div>
