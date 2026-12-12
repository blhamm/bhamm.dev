<?php

use Illuminate\Http\RedirectResponse;
use App\Models\Signee;
use Illuminate\Support\Facades\Auth;
use Livewire\Volt\Component;

new class extends Component {
    public Signee $user;
    public string $message = '';
    public bool $private = false;
    public string $name = '';
    public bool $isAnonymous = false;

    public function mount(string $userId): void
    {
        $this->user = Signee::query()->where('alt_id', $userId)->orWhere('id', $userId)->firstOrFail();

        // Security check
        if (!app()->isLocal() && Auth::guard('signee')->id() !== $this->user->id) {
            abort(403);
        }

        $this->message = $this->user->message ?? '';
        $this->private = (bool) ($this->user->private ?? false);
        $this->isAnonymous = empty($this->user->name) || $this->user->name === 'Anonymous';
        $this->name = $this->isAnonymous ? '' : $this->user->name ?? '';
    }

    public function save(): RedirectResponse
    {
        // Double check auth
        if (!app()->isLocal() && Auth::guard('signee')->id() !== $this->user->id) {
            abort(403);
        }

        $this->validate([
            'message' => 'required|string|max:1000',
            'private' => 'boolean',
            'name' => 'nullable|string|max:255',
        ]);

        $updateData = [
            'message' => $this->message,
            'private' => $this->private,
        ];

        if (!empty(trim($this->name))) {
            $updateData['name'] = trim($this->name);
        }

        $this->user->update($updateData);

        $this->dispatch('guestbook-signed');

        $this->js('$flux.modal("guestbook-modal").close()');

        return redirect()->to('/#guestbook')->with('status', 'Thank you for signing the guestbook!');
    }
}; ?>

<form wire:submit="save" class="space-y-6">
    <div class="space-y-2">
        <p class="font-brand text-pale-night-black dark:text-pale-night-white text-base">Hey, {{ $user->first_name }}!</p>
        <p class="text-pale-night-black/60 dark:text-pale-night-white/60 text-sm">
            @php($place = $user->city ? ($user->state ? "{$user->city}, {$user->state}" : $user->city) : ($user->place_id ?? 'your general area'))
            You'll show up in <span class="text-ink-blue dark:text-pale-night-blue font-semibold">{{ $place }}</span>.
        </p>
    </div>

    @if(empty($user->name) || $user->name === 'Anonymous')
        <flux:input
            wire:model="name"
            class="font-brand"
            label="Name (optional)"
            placeholder="What should I call you?"
            description="Your sign-in didn't share a name. Add one, or you'll show up as Anonymous."
        />
    @endif

    <flux:textarea
        wire:model="message"
        class="font-brand"
        label="Message"
        placeholder="What's on your mind?"
        rows="4"
        description="Say hey, share a thought, whatever you like."
    />

    <flux:checkbox
        wire:model="private"
        label="Keep this message private"
        description="Private notes are just for me and stay off the map."
    />

    <div class="mt-8 flex flex-col gap-3 border-t border-zinc-200 pt-5 sm:flex-row sm:justify-end dark:border-frame">
        <flux:modal.close>
            <x-button class="text-pale-night-black dark:text-pale-night-white ring-pale-night-black/10 dark:ring-white/20 w-full sm:w-auto">Cancel</x-button>
        </flux:modal.close>
        @if(Auth::guard('signee')->user()->social_auth_type === 'github')
            <x-button href="https://github.com/blhamm/bhamm.dev" target="_blank" class="bg-pale-night-black/5 dark:bg-white/5 text-pale-night-black dark:text-pale-night-white ring-pale-night-black/10 dark:ring-white/20 hover:bg-pale-night-black/10 dark:hover:bg-white/10 w-full sm:w-auto">
                <flux:icon.star class="mr-2 size-4" />
                Star on GitHub
            </x-button>
        @endif
        <x-button type="submit" wire:loading.attr="disabled" class="bg-pale-night-green hover:bg-pale-night-green/80 text-pale-night-black ring-pale-night-black/10 dark:ring-white/20 w-full sm:w-auto">
            <span wire:loading.remove>Post to Guestbook</span>
            <span wire:loading>Posting…</span>
        </x-button>
    </div>
</form>
