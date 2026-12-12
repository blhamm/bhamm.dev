@props([
    'size' => 'size-3',
    'gap' => 'gap-2',
])

{{-- The red, yellow and green dots on each terminal window's title bar. Decoration only. --}}
<div aria-hidden="true" {{ $attributes->class(['flex shrink-0', $gap]) }}>
    @foreach (['bg-[#ff5f57]', 'bg-[#febc2e]', 'bg-[#28c840]'] as $color)
        <span @class([$size, 'rounded-full', $color])></span>
    @endforeach
</div>
