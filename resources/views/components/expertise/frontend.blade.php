{{-- Interfaces: one layout reflows from desktop to phone and back. Every block carries its two positions. --}}
@php
    /** @var array<int, array{class: string, d: string, m: string, rx: float, fill: string}> $blocks */
    $blocks = [
        ['class' => 'fe-window', 'd' => '10,28,140,104', 'm' => '44,8,72,144', 'rx' => 12, 'fill' => '0.05'],
        ['class' => 'fe-nav', 'd' => '18,48,28,76', 'm' => '52,28,56,8', 'rx' => 4, 'fill' => '0.16'],
        ['class' => 'fe-hero text-blue-600 dark:text-pale-night-blue', 'd' => '52,48,90,36', 'm' => '52,42,56,34', 'rx' => 5, 'fill' => '0.18'],
        ['class' => 'fe-card', 'd' => '52,90,42,34', 'm' => '52,82,56,28', 'rx' => 5, 'fill' => '0.12'],
        ['class' => 'fe-card', 'd' => '100,90,42,34', 'm' => '52,116,56,28', 'rx' => 5, 'fill' => '0.12'],
        ['class' => 'fe-button text-purple-600 dark:text-pale-night-purple', 'd' => '120,34,22,8', 'm' => '94,15,14,7', 'rx' => 4, 'fill' => '1'],
    ];
@endphp
<div class="expertise-animation-container absolute inset-0 text-cyan-700 dark:text-pale-night-teal" data-type="frontend">
    <svg viewBox="0 0 160 160" class="size-full overflow-visible" fill="none" stroke-linecap="round" stroke-linejoin="round">
        @foreach ($blocks as $block)
            @php([$x, $y, $w, $h] = explode(',', $block['d']))
            <rect class="fe-block {{ $block['class'] }}" data-d="{{ $block['d'] }}" data-m="{{ $block['m'] }}" x="{{ $x }}" y="{{ $y }}" width="{{ $w }}" height="{{ $h }}" rx="{{ $block['rx'] }}" stroke="currentColor" stroke-width="1.5" fill="currentColor" fill-opacity="{{ $block['fill'] }}"/>
        @endforeach
        @foreach ([0, 6, 12] as $offset)
            <circle class="fe-block fe-dot opacity-60" data-d="{{ 20 + $offset }},38" data-m="{{ 54 + $offset }},18.5" cx="{{ 20 + $offset }}" cy="38" r="1.75" fill="currentColor"/>
        @endforeach
        @foreach ([0, 1] as $line)
            <rect class="fe-block fe-line" data-d="60,{{ 60 + $line * 9 }},{{ $line ? 34 : 52 }},4" data-m="58,{{ 52 + $line * 8 }},{{ $line ? 24 : 38 }},4" x="60" y="{{ 60 + $line * 9 }}" width="{{ $line ? 34 : 52 }}" height="4" rx="2" fill="currentColor" class="text-blue-600 opacity-50 dark:text-pale-night-blue"/>
        @endforeach
    </svg>
</div>
