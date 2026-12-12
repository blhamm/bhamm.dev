@props([
    'signeeId' => null,
    'open' => false,
])

{{-- The guestbook form, for a visitor who has signed in. It opens on its own when the sign-in redirect lands here. --}}
@if ($signeeId)
    <x-terminal-modal name="guestbook-modal" title="Sign the Guestbook" file="guestbook" :show="$open">
        <livewire:guestbook-form :user-id="$signeeId" />
    </x-terminal-modal>
@endif
