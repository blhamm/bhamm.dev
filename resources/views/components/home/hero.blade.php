{{-- The small screen height (bars showing), held steady through toolbar changes (see the
     --stable-svh script in partials/head), so on phones the hero ends where the bottom bar begins
     and the typed line sits above it. 100vh ran on under Safari's bar at load. --}}
<section id="hero" class="relative flex h-(--stable-svh) flex-col items-center justify-end overflow-hidden">
    {{-- Avatar and name. pb-15 holds the room the old scroll chevron took (44px plus the 16px gap),
         so the name and the terminal below stay where they were. --}}
    <div class="z-20 mb-8 md:mb-4 flex flex-col items-center gap-4 pb-15 text-center phone-landscape:mb-3 phone-landscape:pb-6">
        <div class="hero-identity">
            <p class="font-brand text-pale-night-black dark:text-pale-night-white text-2xl font-normal md:text-4xl phone-landscape:text-2xl"><span aria-hidden="true" class="hero-bracket mr-2 md:mr-3">[</span>Brandon Hamm<span aria-hidden="true" class="hero-bracket ml-2 md:ml-3">]</span></p>
            <p class="hero-title font-brand mt-2 text-sm font-medium md:text-base">Senior Product Engineer</p>
        </div>
    </div>

    {{-- Terminal Window --}}
    <div class="terminal-parallax-wrapper relative z-10 mx-auto w-full max-w-5xl translate-y-24 md:translate-y-12 phone-landscape:max-w-2xl phone-landscape:translate-y-6">
        <div
            class="terminal-window relative overflow-hidden border-t border-white/50 border-x border-white bg-white/5 shadow-[0_25px_50px_-12px_rgba(0,0,0,0.15),0_-20px_50px_-20px_rgba(0,0,0,0.1)] backdrop-blur-sm dark:border-t-white/5 dark:border-x-white/5 dark:bg-black/15 dark:shadow-[0_25px_50px_-12px_rgba(0,0,0,0.3),0_-20px_50px_-20px_rgba(0,0,0,0.4)] pb-64 -mb-64 ring-1 ring-inset ring-white/20 dark:ring-white/10">
            <div
                class="terminal-header flex items-center border-b border-zinc-200 dark:border-frame px-8 py-6 phone-landscape:px-5 phone-landscape:py-3">
                <x-window-controls size="size-3.5" gap="gap-3"/>
            </div>
            <div class="terminal-body min-h-[320px] px-6 py-12 md:px-12 md:py-20 phone-landscape:min-h-32 phone-landscape:px-8 phone-landscape:py-6">
                {{-- The typed lines cannot wrap and the terminal clips, so the size follows the viewport: a
                     30-character line fits from phones up, capped at 3.5rem on desktop. --}}
                <h1
                    class="typing-animation visible text-pale-night-black dark:text-pale-night-white m-0 leading-tight text-[clamp(1.125rem,5vw,3.5rem)] font-bold phone-landscape:text-[clamp(1.125rem,3.25vw,2rem)]"
                    id="hero-typing"
                ><span class="typing-text">Hey, glad you're here.</span></h1>
            </div>
        </div>
    </div>
</section>
