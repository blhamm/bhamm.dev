{{-- The privacy policy, as a terminal window paging privacy.md: the same frame, title bar and type as the rest of the site. --}}
<flux:modal
    name="privacy-modal"
    variant="bare"
    class="m-auto w-[calc(100%-2rem)] max-w-2xl p-0"
    x-on:modal-show="window.lenis?.stop()"
    x-on:modal-close="window.lenis?.start(); setTimeout(() => { window.ScrollTrigger?.refresh(); window.dispatchEvent(new Event('resize')); }, 200)"
    x-on:close="window.lenis?.start(); setTimeout(() => { window.ScrollTrigger?.refresh(); window.dispatchEvent(new Event('resize')); }, 200)"
>
    <div class="bg-pale-night-white dark:bg-pale-night-black text-pale-night-black/80 dark:text-pale-night-white/80 flex max-h-[calc(100dvh-2rem)] flex-col border border-zinc-200 shadow-[0_30px_80px_-30px_rgba(41,45,62,0.45)] dark:border-frame dark:shadow-[0_30px_80px_-30px_rgba(0,0,0,0.7)]">
        <div class="font-brand flex items-center gap-2 border-b border-zinc-200 py-1 pr-1 pl-4 text-xs dark:border-frame">
            <x-window-controls/>
            <span class="text-pale-night-black/50 dark:text-pale-night-white/50 flex-1 text-center md:text-[13px]">privacy.md</span>
            <flux:modal.close>
                <button type="button" aria-label="Close" class="text-pale-night-black/50 hover:text-pale-night-black dark:text-pale-night-white/50 dark:hover:text-pale-night-white grid size-10 cursor-pointer place-items-center transition-colors">
                    <flux:icon.x-mark variant="micro"/>
                </button>
            </flux:modal.close>
        </div>

        <div class="terminal-scrollbar overflow-y-auto overscroll-contain px-5 py-6 text-sm leading-relaxed md:px-8 md:py-7" data-lenis-prevent>
            <h2 class="font-brand text-pale-night-black dark:text-pale-night-white text-xl"><span class="pr-[0.25em] text-[#0090f7]" aria-hidden="true">&gt;</span>Privacy Policy</h2>
            <p class="font-brand text-pale-night-black/50 dark:text-pale-night-white/50 mt-1 text-xs md:text-[13px]">How I handle your location and profile data.</p>

            <div class="mt-6 space-y-6">
                <p>
                    This guestbook is meant to be lightweight and transparent. When you visit the site, I look up an approximate location from your IP address to place a pin on the map. The lookup runs on this server against a local database, so your IP address isn't sent to a lookup service.
                </p>

                <section class="space-y-2">
                    <h3 class="font-brand text-pale-night-black dark:text-pale-night-white"><span class="text-ink-purple dark:text-pale-night-purple" aria-hidden="true">## </span>What I Collect</h3>
                    <ul class="space-y-1 [&>li]:relative [&>li]:pl-5 [&>li]:before:absolute [&>li]:before:left-0 [&>li]:before:font-brand [&>li]:before:text-pale-night-black/40 [&>li]:before:content-['-'] dark:[&>li]:before:text-pale-night-white/40">
                        <li>Your IP address, so a repeat visit isn't counted twice.</li>
                        <li>Approximate city, state, and country.</li>
                        <li>General geographic coordinates (latitude and longitude).</li>
                        <li>Your name and profile info, if shared by your sign-in provider.</li>
                        <li>Your message, if you choose to sign the guestbook.</li>
                    </ul>
                </section>

                <section class="space-y-2">
                    <h3 class="font-brand text-pale-night-black dark:text-pale-night-white"><span class="text-ink-purple dark:text-pale-night-purple" aria-hidden="true">## </span>How It's Used</h3>
                    <p>
                        Even if your sign-in provider shares your full name, I <strong class="text-ink-blue dark:text-pale-night-blue font-semibold">never</strong> display it publicly. Pins show your first name and last initial (e.g., John D.), a single name if that's all you share, or "Anonymous" if no name is provided.
                    </p>
                    <p>
                        Your data is <strong class="text-ink-blue dark:text-pale-night-blue font-semibold">never</strong> sold, and never used for anything outside this site. It's only here to map recent visitors and let people say hello. Beyond the services below that run the site, nobody else gets it.
                    </p>
                </section>

                <section class="space-y-2">
                    <h3 class="font-brand text-pale-night-black dark:text-pale-night-white"><span class="text-ink-purple dark:text-pale-night-purple" aria-hidden="true">## </span>Services This Site Uses</h3>
                    <ul class="space-y-1 [&>li]:relative [&>li]:pl-5 [&>li]:before:absolute [&>li]:before:left-0 [&>li]:before:font-brand [&>li]:before:text-pale-night-black/40 [&>li]:before:content-['-'] dark:[&>li]:before:text-pale-night-white/40">
                        <li>Cloudflare, which every request passes through on its way to the site.</li>
                        <li>Apple MapKit, which draws the map, so your browser loads it from Apple.</li>
                        <li>GitHub, Google, or Apple, only if you sign in with one of them.</li>
                    </ul>
                </section>

                <section class="space-y-2">
                    <h3 class="font-brand text-pale-night-black dark:text-pale-night-white"><span class="text-ink-purple dark:text-pale-night-purple" aria-hidden="true">## </span>Cookies</h3>
                    <p>
                        Only essential ones: a session cookie that keeps you signed in and protects the guestbook form, and the security cookies Cloudflare sets. No advertising or tracking cookies, so there's no banner to click through.
                    </p>
                </section>

                <p>
                    By signing the guestbook, you agree to have your public message and approximate location shown on the map. You can mark your message private at any time to keep it off the map, and only I'll see it.
                </p>

                <p class="font-brand text-pale-night-black/50 dark:text-pale-night-white/50 text-xs">
                    <span aria-hidden="true"># </span>Built as a small Laravel and MapKit demo. Thanks for being part of it.
                </p>
            </div>
        </div>

        <div class="flex flex-col border-t border-zinc-200 px-5 py-3 sm:flex-row sm:justify-end md:px-8 dark:border-frame">
            <flux:modal.close>
                <x-button class="bg-pale-night-blue hover:bg-pale-night-blue/80 text-pale-night-black ring-pale-night-black/10 dark:ring-white/20 w-full sm:w-auto">
                    I Understand
                </x-button>
            </flux:modal.close>
        </div>
    </div>
</flux:modal>
