{{-- The privacy policy, as a terminal window paging privacy.md. --}}
<x-terminal-modal name="privacy-modal" title="Privacy Policy" file="privacy.md" subtitle="How I handle your location and profile data.">
    <div class="space-y-6">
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

    <x-slot:footer>
        <flux:modal.close>
            <x-button class="bg-pale-night-green hover:bg-pale-night-green/80 text-pale-night-black ring-pale-night-black/10 dark:ring-white/20 w-full sm:w-auto">
                I Understand
            </x-button>
        </flux:modal.close>
    </x-slot:footer>
</x-terminal-modal>
