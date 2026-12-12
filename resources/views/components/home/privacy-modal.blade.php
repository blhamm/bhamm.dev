<flux:modal 
    name="privacy-modal" 
    variant="filled" 
    class="max-w-xl"
    x-on:modal-show="window.lenis?.stop()"
    x-on:modal-close="window.lenis?.start(); setTimeout(() => { window.ScrollTrigger?.refresh(); window.dispatchEvent(new Event('resize')); }, 200)"
    x-on:close="window.lenis?.start(); setTimeout(() => { window.ScrollTrigger?.refresh(); window.dispatchEvent(new Event('resize')); }, 200)"
>
    <div class="space-y-6" data-lenis-prevent>
        <div>
            <flux:heading size="lg" level="2">Privacy Policy</flux:heading>
            <flux:subheading>How I handle your location and profile data.</flux:subheading>
        </div>

        <div class="space-y-4 text-zinc-600 dark:text-zinc-400 text-sm leading-relaxed">
            <p>
                This guestbook is meant to be lightweight and transparent. When you visit the site, I look up an approximate location from your IP address to place a pin on the map. The lookup runs on this server against a local database, so your IP address isn't sent to a lookup service.
            </p>

            <div class="space-y-2">
                <h3 class="font-bold text-pale-night-black dark:text-pale-night-white">What I Collect</h3>
                <ul class="list-disc list-inside space-y-1 ml-2">
                    <li>Your IP address, so a repeat visit isn't counted twice.</li>
                    <li>Approximate city, state, and country.</li>
                    <li>General geographic coordinates (latitude and longitude).</li>
                    <li>Your name and profile info, if shared by your sign-in provider.</li>
                    <li>Your message, if you choose to sign the guestbook.</li>
                </ul>
            </div>

            <div class="space-y-2">
                <h3 class="font-bold text-pale-night-black dark:text-pale-night-white">How It's Used</h3>
                <p>
                    Even if your sign-in provider shares your full name, I <span class="text-pale-night-blue font-bold italic">never</span> display it publicly. Pins show your first name and last initial (e.g., John D.), a single name if that's all you share, or "Anonymous" if no name is provided.
                </p>
                <p>
                    Your data is <span class="text-pale-night-blue font-bold italic">never</span> sold, and never used for anything outside this site. It's only here to map recent visitors and let people say hello. Beyond the services below that run the site, nobody else gets it.
                </p>
            </div>

            <div class="space-y-2">
                <h3 class="font-bold text-pale-night-black dark:text-pale-night-white">Services This Site Uses</h3>
                <ul class="list-disc list-inside space-y-1 ml-2">
                    <li>Cloudflare, which every request passes through on its way to the site.</li>
                    <li>Apple MapKit, which draws the map, so your browser loads it from Apple.</li>
                    <li>GitHub, Google, or Apple, only if you sign in with one of them.</li>
                </ul>
            </div>

            <div class="space-y-2">
                <h3 class="font-bold text-pale-night-black dark:text-pale-night-white">Cookies</h3>
                <p>
                    Only essential ones: a session cookie that keeps you signed in and protects the guestbook form, and the security cookies Cloudflare sets. No advertising or tracking cookies, so there's no banner to click through.
                </p>
            </div>

            <p>
                By signing the guestbook, you agree to have your public message and approximate location shown on the map. You can mark your message private at any time to keep it off the map, and only I'll see it.
            </p>

            <p class="text-xs italic">
                Built as a small Laravel and MapKit demo. Thanks for being part of it.
            </p>
        </div>

        <div class="flex flex-col sm:flex-row sm:justify-end mt-8">
            <flux:modal.close>
                <x-button class="bg-pale-night-blue hover:bg-pale-night-blue/80 text-pale-night-black ring-pale-night-black/10 dark:ring-white/20 w-full sm:w-auto">
                    I Understand
                </x-button>
            </flux:modal.close>
        </div>
    </div>
</flux:modal>
