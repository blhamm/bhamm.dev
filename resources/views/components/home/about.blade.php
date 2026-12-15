{{-- mb-16 beats space-y-24, which Tailwind 4 applies with zero specificity, so the flush rule below sits on About's bottom edge. --}}
{{-- Top padding is the little scroll into About. 2.2rem / 3.3rem is about 45% less than the old 4rem / 6rem. --}}
<div class="relative mx-auto mb-16 w-full max-w-7xl px-4 pt-[2.2rem] sm:px-6 md:pt-[3.3rem] lg:px-8">
    <section
        id="about"
        class="relative"
    >
        <div class="relative grid gap-10 md:h-148 phone-landscape:h-auto md:grid-cols-[minmax(0,1.3fr)_minmax(0,1fr)]">
            <div class="flex flex-col justify-center phone-landscape:pb-12">
                {{-- Two lines, one heading. The caret sits on the last line: the first span
                     ends where the sentence breaks, and a caret there stops at the break. --}}
                <h2 class="text-pale-night-black dark:text-pale-night-white mb-5 flex flex-col items-start text-xl font-bold md:text-4xl">
                    <span class="typing-animation visible caret-off">I design it, build it,</span>
                    <span class="typing-animation typing-continuation visible">and keep it running.</span>
                </h2>
                <p class="text-pale-night-black/80 dark:text-pale-night-white/80 text-lg leading-7 text-pretty">
                    Building for the web since 2008. Today I lead and ship enterprise Laravel platforms:
                    interfaces people enjoy, OAuth done right, queues that don't stall, and tests under everything.
                </p>
                {{-- Two by two, or one row of three once the column is wide enough. 2008 is left to the intro line above. --}}
                <dl class="mt-7 grid grid-cols-2 gap-x-6 gap-y-6 md:grid-cols-[max-content_max-content] md:gap-x-14 xl:grid-cols-[repeat(3,max-content)] xl:gap-x-10 py-6">
                    @foreach ([
                        ['value' => 'Enterprise', 'label' => 'Platform scale'],
                        ['value' => '0 → 1', 'label' => 'Idea to launch'],
                        ['value' => 'End-to-end', 'label' => 'Product ownership'],
                    ] as $stat)
                        <div class="flex flex-col-reverse gap-0.5">
                            <dt class="text-pale-night-black/60 dark:text-pale-night-white/60 text-sm">{{ $stat['label'] }}</dt>
                            <dd class="font-brand text-pale-night-black dark:text-pale-night-white text-2xl leading-7 font-semibold">{{ $stat['value'] }}</dd>
                        </div>
                    @endforeach
                </dl>
                <div class="mt-8 flex flex-wrap items-center gap-5">
                    {{-- Below md the page stacks, so the button goes to Expertise and the text link to the guestbook. From md up the button skips to the guestbook and the text link goes to the kit. Visibility utilities are important because both controls set inline-flex, and Tailwind emits that after hidden. --}}
                    <x-button href="#expertise" class="bg-pale-night-blue hover:bg-pale-night-blue/80 text-pale-night-black ring-pale-night-black/10 dark:ring-white/20 gap-2 md:hidden!">
                        Explore my expertise
                        <flux:icon.arrow-down variant="micro" class="size-4"/>
                    </x-button>
                    <x-button href="#guestbook" class="bg-pale-night-blue hover:bg-pale-night-blue/80 text-pale-night-black ring-pale-night-black/10 dark:ring-white/20 gap-2 hidden! md:inline-flex!">
                        Say Hi
                        <flux:icon.arrow-down variant="micro" class="size-4"/>
                    </x-button>
                    <a href="#guestbook" class="group text-pale-night-black/80 hover:text-pale-night-black decoration-pale-night-blue/40 hover:decoration-pale-night-blue dark:text-pale-night-white/80 dark:hover:text-pale-night-white inline-flex items-center gap-1.5 font-medium underline underline-offset-4 transition-colors md:hidden!">
                        Say Hi
                        <flux:icon.arrow-down variant="micro" class="size-4 transition-transform group-hover:translate-y-0.5"/>
                    </a>
                    <a href="#kit" class="group text-pale-night-black/80 hover:text-pale-night-black decoration-pale-night-blue/40 hover:decoration-pale-night-blue dark:text-pale-night-white/80 dark:hover:text-pale-night-white inline-flex items-center gap-1.5 font-medium underline underline-offset-4 transition-colors hidden! md:inline-flex!">
                        See My Tool Kit
                        <flux:icon.arrow-down variant="micro" class="size-4 transition-transform group-hover:translate-y-0.5"/>
                    </a>
                </div>
            </div>
            {{-- Bleeds past the page padding so the photo meets the screen edge on phones and the frame rail on desktop, rather than stopping short with a hard cut. --}}
            <div class="relative -mx-4 flex items-end justify-end overflow-hidden sm:-mx-6 md:mx-0 md:-mr-6 lg:-mr-8">
                <div class="pointer-events-none absolute bottom-[18%] left-1/2 aspect-square w-4/5 -translate-x-1/2 rounded-full bg-[radial-gradient(circle,rgba(255,255,255,0.09),rgba(255,255,255,0.03)_45%,transparent_70%)] dark:bg-[radial-gradient(circle,rgba(130,170,255,0.05),rgba(130,170,255,0.015)_45%,transparent_70%)]" aria-hidden="true"></div>
                <img class="relative block h-auto w-full max-w-none md:h-135 md:w-auto phone-landscape:h-auto phone-landscape:max-h-[75svh] phone-landscape:w-auto phone-landscape:max-w-full" src="/images/me2-1024.webp" srcset="/images/me2-1024.webp 1024w, /images/me2.webp 2030w" sizes="(min-width: 768px) 502px, 298px" width="1024" height="1102" loading="lazy" decoding="async" alt="Brandon Hamm">
            </div>
        </div>
    </section>
</div>
