<?php

use App\Models\Signee;
use App\Models\Visitor;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Laravel\Pennant\Feature;
use Livewire\Attributes\On;
use Livewire\Volt\Component;

new class extends Component {
    #[On('guestbook-signed')]
    public function refreshMap(): void
    {
        Cache::forget('guestbook_map_points_with_signees');
        Cache::forget('guestbook_map_points_without_signees');
    }

    /**
        @return mixed[]
    */
    public function with(): array
    {
        // Anonymous HTML can go in the back-forward cache. Signed-in HTML
        // stays no-store because it names the visitor and offers sign-out.
        if (! Auth::guard('signee')->check()) {
            $this->enableBackButtonCache();
        }

        $featureKey = Feature::active('guestbook-signees') ? 'with_signees' : 'without_signees';

        $points = Cache::remember("guestbook_map_points_{$featureKey}", now()->addMinutes(5), function () {
            $signees = collect();

            if (Feature::active('guestbook-signees')) {
                $signees = Signee::query()
                    ->where('private', false)
                    ->whereHas('location', fn (Builder $query) => $query->whereNotNull(['latitude', 'longitude']))
                    ->with('location')
                    ->latest('created_at')
                    ->limit(200)
                    ->get()
                    ->map(fn (Signee $signee) => [
                        'type' => 'signee',
                        'name' => $signee->display_name,
                        'message' => $signee->message,
                        'lat' => $signee->latitude,
                        'lng' => $signee->longitude,
                    ]);
            }

            $visitors = Visitor::query()
                ->whereHas('location', fn (Builder $query) => $query->whereNotNull(['latitude', 'longitude']))
                ->with('location')
                ->latest('created_at')
                ->limit(200)
                ->get()
                ->map(fn (Visitor $visitor) => [
                    'type' => 'visitor',
                    'lat' => $visitor->latitude,
                    'lng' => $visitor->longitude,
                    'city' => $visitor->city,
                    'state' => $visitor->state,
                ]);

            return $signees->concat($visitors);
        });

        return [
            'points' => $points,
            'authenticated' => Auth::guard('signee')->check(),
            'signee' => Auth::guard('signee')->user()
        ];
    }
}; ?>

<div class="space-y-8">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-8 relative" id="guestbook-header">
        <div class="relative z-10">
            <h2 class="typing-animation visible text-pale-night-black dark:text-pale-night-white text-xl font-bold md:text-3xl">
                @if($authenticated)
                    Thanks, {{ $signee->first_name }}
                @else
                    Say Hi, Stranger
                @endif
            </h2>
            <p class="text-zinc-500 dark:text-zinc-400 mt-2 max-w-xl text-lg leading-relaxed">
                @if($authenticated)
                    You're on the map! If you're into Laravel, product engineering, or anything else here, hit me up. I'm always happy to talk shop.
                    @if($signee->social_auth_type === 'github')
                        And if you dug the build, a star on the repo would make my day.
                    @endif
                @else
                    Drop a pin and leave a note! I love seeing where everyone's stopping by from. It's a little Laravel
                    demo too, so poke around.
                @endif
            </p>
        </div>

        <div class="relative z-10 flex flex-col items-center justify-center gap-6 w-full md:w-auto">

            @if($authenticated)
                <div
                    class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 relative z-10 w-full sm:w-auto">
                    @if($signee->social_auth_type === 'github')
                        <x-button href="https://github.com/blhamm/bhamm.dev" target="_blank"
                                  class="bg-pale-night-black/5 dark:bg-white/5 text-pale-night-black dark:text-pale-night-white ring-pale-night-black/10 dark:ring-white/20 hover:bg-pale-night-black/10 dark:hover:bg-white/10 w-full sm:w-auto">
                            <flux:icon.star class="mr-2 size-4"/>
                            Star on GitHub
                        </x-button>
                    @endif
                    <flux:modal.trigger name="guestbook-modal">
                        <x-button
                            class="bg-pale-night-blue hover:bg-pale-night-blue/80 text-pale-night-black ring-pale-night-black/10 dark:ring-white/20 w-full sm:w-auto">
                            Edit Message
                        </x-button>
                    </flux:modal.trigger>
                </div>
            @else
                <div class="relative z-10 w-full sm:w-auto">
                    <flux:dropdown align="center" class="w-full sm:w-auto">
                        <x-button icon-trailing="chevron-down"
                                  class="bg-pale-night-blue hover:bg-pale-night-blue/80 text-pale-night-black ring-pale-night-black/10 dark:ring-white/20 w-full sm:w-auto">
                            Sign the Guestbook
                        </x-button>

                        {{-- A small terminal window, like the rest of the site; on phones it is a sheet that slides up from the bottom edge with larger rows. Flux adds its own classes and positions the menu inline, so these overrides are marked important. --}}
                        @php($providerItemClasses = 'font-brand rounded-none! px-4! py-2.5! text-[13px]! font-normal! max-sm:min-h-13! max-sm:px-5! max-sm:text-[15px]! text-pale-night-black/80! data-active:bg-pale-night-blue/15! data-active:text-pale-night-black! dark:text-pale-night-white/80! dark:data-active:bg-pale-night-blue/10! dark:data-active:text-pale-night-white!')
                        <flux:menu class="font-brand min-w-64 rounded-none! border-zinc-200! bg-pale-night-white! p-0! pb-1.5! shadow-[0_20px_50px_-20px_rgba(41,45,62,0.45)]! dark:border-frame! dark:bg-pale-night-black! dark:shadow-[0_20px_50px_-20px_rgba(0,0,0,0.7)]! max-sm:fixed! max-sm:inset-x-0! max-sm:top-auto! max-sm:bottom-0! max-sm:w-full! max-sm:max-w-none! max-sm:border-x-0! max-sm:border-b-0! max-sm:pb-[max(0.75rem,env(safe-area-inset-bottom))]! max-sm:shadow-[0_-20px_50px_-20px_rgba(41,45,62,0.45)]! dark:max-sm:shadow-[0_-20px_50px_-20px_rgba(0,0,0,0.7)]! max-sm:transition-[translate] max-sm:duration-300 max-sm:ease-out max-sm:starting:translate-y-full motion-reduce:transition-none">
                            <div class="mb-1.5 flex items-center gap-2 border-b border-zinc-200 px-3 py-2 text-xs max-sm:px-5 max-sm:py-3 max-sm:text-[13px] dark:border-frame" aria-hidden="true">
                                <x-window-controls size="size-2" gap="gap-1.5"/>
                                <span class="text-pale-night-black/50 dark:text-pale-night-white/50 flex-1 pr-8 text-center">auth</span>
                            </div>
                            @feature('auth-github')
                            <flux:menu.item href="{{ route('social.redirect', 'github') }}" class="{{ $providerItemClasses }}">
                                <x-slot name="icon">
                                    <flux:icon.github variant="micro" class="me-3"/>
                                </x-slot>
                                Sign in with GitHub
                            </flux:menu.item>
                            @endfeature

                            @feature('auth-google')
                            <flux:menu.item href="{{ route('social.redirect', 'google') }}" class="{{ $providerItemClasses }}">
                                <x-slot name="icon">
                                    <flux:icon.google variant="micro" class="me-3"/>
                                </x-slot>
                                Sign in with Google
                            </flux:menu.item>
                            @endfeature

                            @feature('auth-apple')
                            <flux:menu.item href="{{ route('social.redirect', 'apple') }}" class="{{ $providerItemClasses }}">
                                <x-slot name="icon">
                                    <flux:icon.apple variant="micro" class="me-3"/>
                                </x-slot>
                                Sign in with Apple
                            </flux:menu.item>
                            @endfeature
                        </flux:menu>
                    </flux:dropdown>
                </div>
            @endif

            <div class="flex items-center gap-2">
                <flux:modal.trigger name="privacy-modal">
                    <button
                        class="relative z-10 inline-flex min-h-11 items-center gap-1.5 px-2 text-[13px] text-zinc-500 transition-colors hover:text-pale-night-blue dark:text-zinc-400">
                        <flux:icon.lock-closed class="size-3"/>
                        <span>Privacy Policy</span>
                    </button>
                </flux:modal.trigger>

                @if($authenticated)
                    <span class="text-zinc-500 dark:text-zinc-400 text-xs relative z-10">|</span>
                    <form method="POST" action="{{ route('signee.logout') }}" class="inline relative z-10">
                        @csrf
                        <button type="submit"
                                class="inline-flex min-h-11 items-center px-2 text-[13px] text-zinc-500 transition-colors hover:text-pale-night-blue dark:text-zinc-400">
                            Sign Out
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    {{-- Square and bled past the section padding, so the map fills the framed
         cell rail to rail and sits on the rule below it, with a top border only. --}}
    <div class="guestbook-map-container relative isolate -mx-4 overflow-hidden border-t border-zinc-200 sm:-mx-6 lg:-mx-8 min-[1360px]:border-x dark:border-frame"
         style="height: 600px; clip-path: inset(0); contain: paint;"
         x-data="guestbookMap(@js($points))"
         x-effect="points = @js($points)"
         x-on:click="isActivated = true"
         x-on:click.away="isActivated = false">

        <div x-ref="map" class="absolute inset-0 h-full w-full bg-pale-night-white dark:bg-pale-night-black overflow-hidden z-0" wire:ignore style="contain: paint;"></div>

        {{-- The map ignores scroll and drag until it is opened, so the page scrolls past it. A real
             button, so a keyboard can open it too; the click bubbles up to the container. --}}
        <button type="button" x-show="!isActivated"
             class="absolute inset-0 z-20 flex items-center justify-center bg-black/5 dark:bg-black/20 cursor-pointer group transition-all duration-300"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0">
            <div
                class="bg-pale-night-white/90 dark:bg-pale-night-black/90 px-6 py-3 rounded-full border border-pale-night-black/10 dark:border-white/10 shadow-2xl flex items-center gap-3 transform group-hover:scale-105 transition-all duration-300">
                <flux:icon.hand-raised class="size-5 text-pale-night-blue animate-pulse"/>
                <span class="text-sm font-medium text-pale-night-black dark:text-pale-night-white">Explore the map</span>
            </div>
        </button>

        {{-- Deactivate Button --}}
        <button type="button" x-show="isActivated"
                x-on:click.stop="isActivated = false"
                aria-label="Close map"
                class="absolute top-6 right-6 z-30 bg-pale-night-white/80 dark:bg-pale-night-black/80 backdrop-blur-md rounded-lg p-2 text-pale-night-black dark:text-white border border-pale-night-black/10 dark:border-white/10 shadow-xl transition-all duration-300 hover:scale-110 active:scale-95 cursor-pointer"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0">
            <flux:icon.x-mark class="size-5"/>
        </button>

        {{-- Map Overlay for Legend --}}
        <div class="absolute bottom-6 right-6 z-30 flex flex-col sm:flex-row gap-2">
            @feature('guestbook-signees')
            <button x-on:click="toggleLayer('signee')"
                    :class="showSignees ? 'opacity-100' : 'opacity-50 grayscale'"
                    class="bg-pale-night-white/80 dark:bg-pale-night-black/80 backdrop-blur-md rounded-lg px-4 py-2 text-xs text-pale-night-black dark:text-white border border-pale-night-black/10 dark:border-white/10 shadow-xl flex items-center transition-all duration-300 hover:scale-105 active:scale-95 cursor-pointer">
                <span
                    class="inline-block w-2 h-2 rounded-full bg-pale-night-blue mr-2 shadow-[0_0_8px_rgba(130,170,255,0.6)]"></span>
                Signee
            </button>
            @endfeature
            <button x-on:click="toggleLayer('visitor')"
                    :class="showVisitors ? 'opacity-100' : 'opacity-50 grayscale'"
                    class="bg-pale-night-white/80 dark:bg-pale-night-black/80 backdrop-blur-md rounded-lg px-4 py-2 text-xs text-pale-night-black dark:text-white border border-pale-night-black/10 dark:border-white/10 shadow-xl flex items-center transition-all duration-300 hover:scale-105 active:scale-95 cursor-pointer">
                <span
                    class="inline-block w-2 h-2 rounded-full bg-pale-night-green mr-2 animate-pulse shadow-[0_0_8px_rgba(195,232,141,0.6)]"></span>
                Recent Visitor
            </button>
        </div>
    </div>

    @push('styles')
        <style>
            /* MapKit JS Custom Styles */
            .guestbook-map-container {
                overflow: hidden !important;
                clip-path: inset(0) !important;
                -webkit-clip-path: inset(0) !important;
                contain: paint !important;
                isolation: isolate;
            }

            .guestbook-map-container [x-ref="map"],
            .guestbook-map-container .mk-map-view,
            .guestbook-map-container canvas {
                background: transparent !important;
                overflow: hidden !important;
                /* WebKit specific mask clipping */
                -webkit-mask-image: linear-gradient(white, white);
                /* Firefox fix for overflow: hidden with hardware acceleration */
                mask-image: linear-gradient(white, white);
                /* Modern browsers clip path */
                clip-path: inset(0) !important;
                -webkit-clip-path: inset(0) !important;
                /* Paint containment */
                contain: paint !important;
                /* Force composite layer */
                transform: translateZ(0);
            }
        </style>
    @endpush

</div>
