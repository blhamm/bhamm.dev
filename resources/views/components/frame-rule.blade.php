@props(['flush' => false])

{{-- A hairline between sections. On wide screens it meets the frame rails at
     small crosses; narrower, it runs edge to edge without them. It sits
     halfway into the 6rem section gap, so it adds no height. Flush
     sits it right on the bottom of a section with a 4rem gap below it. --}}
<div aria-hidden="true" data-section-rule @class([
    'pointer-events-none relative mx-auto h-px w-full max-w-7xl bg-zinc-200 dark:bg-frame',
    '-mt-12 mb-12' => ! $flush,
    '-mt-16 mb-12' => $flush,
])>
    @foreach (['-left-1', '-right-1'] as $side)
        <span class="{{ $side }} absolute hidden min-[1360px]:block -top-[5px] size-[11px] -mx-px text-zinc-400 bg-[linear-gradient(currentColor,currentColor)_center/1px_100%_no-repeat,linear-gradient(currentColor,currentColor)_center/100%_1px_no-repeat] dark:text-white/40"></span>
    @endforeach
</div>
