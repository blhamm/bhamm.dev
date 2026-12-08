@props(['subtle' => false])
<span {{ $attributes->class([
    'inline-flex items-center rounded-full px-3 py-1 text-xs ring-1 ring-inset',
    'bg-pale-night-black/5 dark:bg-pale-night-white/10 font-semibold text-pale-night-black dark:text-pale-night-white ring-pale-night-black/10 dark:ring-pale-night-white/20' => ! $subtle,
    'font-medium text-pale-night-black/60 dark:text-pale-night-white/55 ring-pale-night-black/10 dark:ring-pale-night-white/10' => $subtle,
]) }}>
    {{ $slot }}
</span>
