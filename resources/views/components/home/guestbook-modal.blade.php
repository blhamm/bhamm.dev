@props([
    'signeeId' => null,
    'open' => false,
])

{{-- The guestbook form, for a visitor who has signed in. It opens on its own when the sign-in redirect lands here. --}}
@if ($signeeId)
    <x-modal name="guestbook-modal" title="Sign the Guestbook" :show="$open" :show-close="false">
        <livewire:guestbook-form :user-id="$signeeId" />
    </x-modal>
@endif
