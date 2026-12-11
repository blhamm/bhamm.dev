{{-- Delivery: the pipeline checks off each stage, then a rolling deploy swaps pods one at a time.
     Each ops-segment stops at a circle's edge. The static drawing is the finished pipeline. --}}
@php
    $opsStages = [24, 61.33, 98.67, 136];
    $opsRadius = 7;
    $opsLead = 8;
    $opsSegments = [[$opsLead, $opsStages[0] - $opsRadius]];

    foreach ($opsStages as $opsIndex => $opsStage) {
        if ($opsIndex === 0) {
            continue;
        }

        $opsSegments[] = [$opsStages[$opsIndex - 1] + $opsRadius, $opsStage - $opsRadius];
    }
@endphp
<div class="expertise-animation-container absolute inset-0 text-[#5a8a1f] dark:text-pale-night-green" data-type="devops">
    <svg viewBox="0 0 160 160" class="size-full overflow-visible" fill="none" stroke-linecap="round" stroke-linejoin="round">
        <line x1="{{ $opsLead }}" y1="30" x2="136" y2="30" stroke="currentColor" stroke-width="1.5" class="opacity-20"/>
        @foreach ($opsSegments as [$opsFrom, $opsTo])
            <line class="ops-segment" x1="{{ $opsFrom }}" y1="30" x2="{{ $opsTo }}" y2="30" stroke="currentColor" stroke-width="1.75" pathLength="1"/>
        @endforeach

        @foreach ($opsStages as $x)
            <g class="ops-stage">
                <circle cx="{{ $x }}" cy="30" r="7" stroke="currentColor" stroke-width="1.5" fill="var(--color-pale-night-white)" class="dark:fill-pale-night-black"/>
                <circle class="ops-stage-fill" cx="{{ $x }}" cy="30" r="7" fill="currentColor"/>
                <path class="ops-check text-white dark:text-pale-night-black" d="M{{ $x - 3 }} 30.25l2 2 4-4.5" stroke="currentColor" stroke-width="1.75" pathLength="1"/>
            </g>
        @endforeach

        <rect x="14" y="52" width="132" height="98" rx="14" stroke="currentColor" stroke-width="1.25" stroke-dasharray="3 4" class="opacity-35"/>

        @foreach ([70, 108] as $y)
            @foreach ([26, 66, 106] as $x)
                <g class="ops-pod" data-x="{{ $x + 14 }}" data-y="{{ $y + 13 }}">
                    <g class="ops-pod-old text-pale-night-black/35 dark:text-white/30" opacity="0">
                        <rect x="{{ $x }}" y="{{ $y }}" width="28" height="26" rx="7" stroke="currentColor" stroke-width="1.5"/>
                        <circle cx="{{ $x + 14 }}" cy="{{ $y + 13 }}" r="2.5" fill="currentColor"/>
                    </g>
                    <g class="ops-pod-new">
                        <rect x="{{ $x }}" y="{{ $y }}" width="28" height="26" rx="7" stroke="currentColor" stroke-width="1.5" fill="currentColor" fill-opacity="0.14"/>
                        <path d="M{{ $x + 14 }} {{ $y + 7.5 }}l4.75 2.75v5.5L{{ $x + 14 }} {{ $y + 18.5 }}l-4.75-2.75v-5.5z" stroke="currentColor" stroke-width="1.5"/>
                    </g>
                </g>
            @endforeach
        @endforeach
    </svg>
</div>
