{{-- The one-off notice a redirect leaves behind: a sign-in that didn't go through, or thanks for
     signing the guestbook. Errors stay until dismissed; thanks fade out on their own. --}}
@php
    $isError = session()->has('error');
    $message = session('error') ?? session('status');
@endphp

@if ($message)
    <div
        x-data="{ shown: true }"
        x-show="shown"
        x-transition.opacity.duration.300ms
        @unless ($isError) x-init="setTimeout(() => shown = false, 8000)" @endunless
        role="{{ $isError ? 'alert' : 'status' }}"
        {{ $attributes->class('border-zinc-200 bg-pale-night-white text-pale-night-black dark:border-frame dark:bg-pale-night-black dark:text-pale-night-white fixed inset-x-4 bottom-6 z-60 mx-auto flex max-w-md items-center gap-3 border py-2 pr-2 pl-4 text-sm shadow-xl') }}
    >
        @if ($isError)
            <flux:icon.exclamation-circle variant="mini" class="text-ink-orange dark:text-orange-on-dark size-5 shrink-0"/>
        @else
            <flux:icon.check-circle variant="mini" class="text-ink-green dark:text-pale-night-green size-5 shrink-0"/>
        @endif
        <p class="flex-1">{{ $message }}</p>
        <button type="button" x-on:click="shown = false" aria-label="Dismiss" class="text-pale-night-black/60 hover:text-pale-night-black dark:text-pale-night-white/60 dark:hover:text-pale-night-white inline-flex size-11 shrink-0 cursor-pointer items-center justify-center transition-colors">
            <flux:icon.x-mark variant="micro" class="size-4"/>
        </button>
    </div>
@endif
