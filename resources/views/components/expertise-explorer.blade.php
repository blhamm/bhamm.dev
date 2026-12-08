@php
    /**
     * Expertise areas shown in the terminal list and the detail panel.
     *
     * @var array<int, array{key: string, title: string, summary: string, eyebrow: string, description: string, specs: array<int, array{title: string, body: string}>, cta: string, modal: string, buttonClass: string, accentClass: string, markerClass: string}> $areas
     */
    $areas = [
        [
            'key' => 'laravel',
            'title' => 'Laravel & PHP Expertise',
            'summary' => 'Eloquent, queues & Pest · 10+ years',
            'eyebrow' => 'Primary Stack · 10+ Years',
            'description' => 'Building with Laravel for over a decade. From robust Eloquent models to high throughput queues, I know the framework inside and out.',
            'specs' => [
                ['title' => 'Eloquent & Query Tuning', 'body' => 'Lean models, eager loading and the right indexes, so pages stay fast as tables grow.'],
                ['title' => 'Queues & Horizon', 'body' => 'Batched, retry-safe jobs that move millions of records a day without waking anyone up.'],
                ['title' => 'Testing with Pest', 'body' => 'Feature tests on every endpoint, so refactors and upgrades ship with confidence.'],
                ['title' => 'Upgrades & Open Source', 'body' => 'Apps carried from Laravel 5 to the latest release without downtime, plus a few open-source packages I\'ve published.'],
            ],
            'cta' => 'How I build with Laravel',
            'modal' => 'laravel-modal',
            'buttonClass' => 'hover-theme-laravel',
            'accentClass' => 'text-blh-orange',
            'markerClass' => 'shadow-[inset_2px_0_0_var(--color-blh-orange)]',
        ],
        [
            'key' => 'api',
            'title' => 'API & Backend System Design',
            'summary' => 'OAuth2, event-driven, built for scale',
            'eyebrow' => 'Backend · APIs & Auth',
            'description' => 'Building clean, reliable APIs that just work. Deep experience with OAuth2, event-driven architecture, and backends designed to handle scale smoothly.',
            'specs' => [
                ['title' => 'Self-Documenting REST', 'body' => 'Clean endpoints, semantic HTTP and predictable behavior, so nobody digs through docs for a basic request.'],
                ['title' => 'OAuth2 & Security', 'body' => 'PKCE for SPAs and client credentials for services: data stays locked down without painful onboarding.'],
                ['title' => 'Async Workflows', 'body' => 'Heavy lifting moves to Redis-backed queues with smart retries, so nothing drops when traffic spikes.'],
                ['title' => 'Pragmatic Architecture', 'body' => 'Knowing when to cache and how systems degrade, and keeping things simple while they scale.'],
            ],
            'cta' => 'See my API approach',
            'modal' => 'api-modal',
            'buttonClass' => 'hover-theme-api',
            'accentClass' => 'text-blue-600 dark:text-pale-night-blue',
            'markerClass' => 'shadow-[inset_2px_0_0_var(--color-pale-night-blue)]',
        ],
        [
            'key' => 'database',
            'title' => 'Database Mastery & Data Layer',
            'summary' => 'PostgreSQL, MySQL & Redis',
            'eyebrow' => 'Data Layer · SQL & Redis',
            'description' => 'Getting databases to behave under load. From complex relational modeling in PostgreSQL to low-latency Redis caching, I focus on query efficiency and data integrity.',
            'specs' => [
                ['title' => 'Relational Stores', 'body' => 'PostgreSQL, MySQL and SQLite for rock-solid ACID compliance and relational integrity.'],
                ['title' => 'Caching & In-Memory', 'body' => 'Redis for fast sessions, queues, rate limiting and real-time state.'],
                ['title' => 'Schemas That Scale', 'body' => 'Data models that grow naturally, without premature over-engineering.'],
                ['title' => 'Query Profiling', 'body' => 'Indexes that balance reads and writes, and slow queries caught before they become production fires.'],
            ],
            'cta' => 'How I model data',
            'modal' => 'database-modal',
            'buttonClass' => 'hover-theme-db',
            'accentClass' => 'text-amber-600 dark:text-pale-night-yellow',
            'markerClass' => 'shadow-[inset_2px_0_0_var(--color-pale-night-yellow)]',
        ],
        [
            'key' => 'observability',
            'title' => 'Observability & System Reliability',
            'summary' => 'Telemetry, logging & tracing',
            'eyebrow' => 'Reliability · SRE',
            'description' => 'Catching issues before users do. Setting up solid telemetry, structured logging, and distributed tracing so bottlenecks and production fires are diagnosed in seconds.',
            'specs' => [
                ['title' => 'Metrics & Tracing', 'body' => 'Grafana dashboards and OTLP telemetry that follow requests across services.'],
                ['title' => 'Alerts That Matter', 'body' => 'Paging on real user pain, like error rates and latency spikes, not noisy CPU warnings.'],
                ['title' => 'Structured Logging', 'body' => 'Logs you can query, so production fires are diagnosed in seconds.'],
                ['title' => 'Real-World Visibility', 'body' => 'Clear insight into how the system behaves under real traffic, instead of guessing.'],
            ],
            'cta' => 'How I catch issues early',
            'modal' => 'observability-modal',
            'buttonClass' => 'hover-theme-obs',
            'accentClass' => 'text-blh-red dark:text-pale-night-red',
            'markerClass' => 'shadow-[inset_2px_0_0_var(--color-pale-night-red)]',
        ],
        [
            'key' => 'devops',
            'title' => 'Deployment & Infrastructure',
            'summary' => 'Zero-downtime, automated releases',
            'eyebrow' => 'Delivery · CI/CD & IaC',
            'description' => 'Shipping code with zero downtime. Automating deployments, containerized environments, and cloud infrastructure so releases are boring, predictable, and reliable.',
            'specs' => [
                ['title' => 'Docker & CI/CD', 'body' => 'Multi-stage builds, artifact caching and GitHub Actions that catch bugs before staging.'],
                ['title' => 'Infrastructure as Code', 'body' => 'Ansible and Terraform keep dev and production in lockstep, with no drift.'],
                ['title' => 'Zero-Downtime Releases', 'body' => 'Automated deploys that make shipping routine, safe and completely boring.'],
                ['title' => 'Cloud Environments', 'body' => 'Containerized services on AWS that behave the same everywhere they run.'],
            ],
            'cta' => 'See my deploy pipeline',
            'modal' => 'devops-modal',
            'buttonClass' => 'hover-theme-devops',
            'accentClass' => 'text-[#5a8a1f] dark:text-pale-night-green',
            'markerClass' => 'shadow-[inset_2px_0_0_var(--color-pale-night-green)]',
        ],
        [
            'key' => 'engineering',
            'title' => 'Engineering Standards & Craft',
            'summary' => 'Tests, types & clean history',
            'eyebrow' => 'Craft · Every Codebase',
            'description' => 'Writing maintainable code you actually enjoy coming back to. Heavy focus on SOLID principles, static analysis, and treating Pest/PHPUnit tests as core design tools.',
            'specs' => [
                ['title' => 'Testing as Design', 'body' => 'Pest and PHPUnit specify behavior, so refactoring is fast and fearless.'],
                ['title' => 'Type Safety', 'body' => 'TypeScript on the front and strict PHPStan on the back, so the compiler catches it first.'],
                ['title' => 'Pragmatic SOLID', 'body' => 'Principles applied where they help the code, not as ceremony.'],
                ['title' => 'Clean History', 'body' => 'Commits that explain the why, and careful dependency management for a secure supply chain.'],
            ],
            'cta' => 'My engineering standards',
            'modal' => 'engineering-modal',
            'buttonClass' => 'hover-theme-eng',
            'accentClass' => 'text-purple-600 dark:text-pale-night-purple',
            'markerClass' => 'shadow-[inset_2px_0_0_var(--color-pale-night-purple)]',
        ],
        [
            'key' => 'frontend',
            'title' => 'Frontend Architecture & Design Systems',
            'summary' => 'Design systems, Vue & React',
            'eyebrow' => 'Interfaces · Design to Code',
            'description' => 'Bridging design and code. Translating Figma wireframes into pixel-perfect, accessible interfaces using Tailwind CSS and modern reactive components.',
            'specs' => [
                ['title' => 'Design Systems', 'body' => 'Reusable components, tokens and accessible patterns that give teams real leverage.'],
                ['title' => 'Vue, React & TypeScript', 'body' => 'Vue for clean SPAs, React when complexity demands it, and TypeScript across the board.'],
                ['title' => 'Figma to Code', 'body' => 'Design and code as one continuum, with pixel-perfect delivery built in from day one.'],
                ['title' => 'Accessible & Responsive', 'body' => 'Solid vanilla JS and modern CSS, so good layouts come naturally.'],
            ],
            'cta' => 'How I build interfaces',
            'modal' => 'frontend-modal',
            'buttonClass' => 'hover-theme-fe',
            'accentClass' => 'text-cyan-700 dark:text-pale-night-teal',
            'markerClass' => 'shadow-[inset_2px_0_0_var(--color-pale-night-teal)]',
        ],
    ];
@endphp

<div
    x-data="{
        selected: '{{ $areas[0]['key'] }}',
        open: false,
        keys: @js(array_column($areas, 'key')),
        focusArea(step) {
            const current = this.keys.indexOf(this.selected);
            const next = step === 'first' ? 0 : step === 'last' ? this.keys.length - 1 : (current + step + this.keys.length) % this.keys.length;
            this.selected = this.keys[next];
            document.getElementById('expertise-tab-' + this.selected).focus();
        },
        showArea(key) {
            this.selected = key;
            if (window.innerWidth >= 768) return;
            this.open = true;
            this.$nextTick(() => this.scrollToTop());
        },
        showList() {
            this.open = false;
            this.$nextTick(() => this.scrollToTop());
        },
        scrollToTop() {
            if (this.$root.getBoundingClientRect().top >= 64) return;
            window.lenis ? window.lenis.scrollTo(this.$root, { offset: -80 }) : this.$root.scrollIntoView({ behavior: 'smooth' });
        },
    }"
    class="relative z-10 mx-auto grid w-full max-w-7xl gap-8 px-4 sm:px-6 md:grid-cols-[minmax(0,25rem)_minmax(0,1fr)] lg:px-8"
>
    {{-- Terminal list --}}
    <div :class="open && 'max-md:hidden'" class="font-brand flex flex-col overflow-hidden rounded-3xl border border-pale-night-black/10 bg-white/60 ring-1 ring-inset ring-white/20 backdrop-blur-sm dark:border-white/5 dark:bg-black/15 dark:ring-white/10">
        <div class="flex h-13 items-center gap-2 border-b border-pale-night-black/5 px-5 dark:border-white/10">
            <div class="h-3 w-3 rounded-full bg-[#ff5f56]"></div>
            <div class="h-3 w-3 rounded-full bg-[#ffbd2e]"></div>
            <div class="h-3 w-3 rounded-full bg-[#27c93f]"></div>
            <span class="text-pale-night-black/50 dark:text-pale-night-white/50 ml-3 text-sm">~/expertise</span>
            <span class="text-pale-night-black/40 dark:text-pale-night-white/40 ml-auto text-xs">{{ count($areas) }} areas</span>
        </div>

        <div class="flex flex-1 flex-col gap-1 px-3 pt-4 pb-3">
            <p class="text-pale-night-black/85 dark:text-pale-night-white/85 mx-3 mb-2.5 text-sm">
                <span class="text-[#5a8a1f] dark:text-pale-night-green">~/expertise</span>
                <span class="text-pale-night-black/40 dark:text-pale-night-white/40">$</span>
                ls areas/
            </p>

            <div
                role="tablist"
                aria-label="Expertise areas"
                aria-orientation="vertical"
                x-on:keydown.down.prevent="focusArea(1)"
                x-on:keydown.up.prevent="focusArea(-1)"
                x-on:keydown.home.prevent="focusArea('first')"
                x-on:keydown.end.prevent="focusArea('last')"
                class="flex flex-col gap-1"
            >
                @foreach ($areas as $area)
                    <button
                        type="button"
                        role="tab"
                        id="expertise-tab-{{ $area['key'] }}"
                        aria-controls="expertise-panel-{{ $area['key'] }}"
                        :aria-selected="selected === '{{ $area['key'] }}'"
                        :tabindex="selected === '{{ $area['key'] }}' ? 0 : -1"
                        x-on:click="showArea('{{ $area['key'] }}')"
                        class="grid cursor-pointer grid-cols-[minmax(0,1fr)_1rem] items-start gap-x-3 rounded-lg px-3 py-3 text-left transition-colors hover:bg-pale-night-black/5 dark:hover:bg-white/5"
                        :class="selected === '{{ $area['key'] }}' && 'rounded-l bg-pale-night-black/5 dark:bg-white/6 {{ $area['markerClass'] }}'"
                    >
                        <span class="flex min-w-0 flex-col gap-0.5">
                            <span
                                class="text-base leading-5.5"
                                :class="selected === '{{ $area['key'] }}' ? 'font-semibold {{ $area['accentClass'] }}' : 'font-medium text-pale-night-black/90 dark:text-pale-night-white/90'"
                            >{{ $area['title'] }}</span>
                            <span class="text-pale-night-black/45 dark:text-pale-night-white/45 text-sm leading-5">
                                <span class="text-pale-night-black/30 dark:text-pale-night-white/30">//</span> {{ $area['summary'] }}
                            </span>
                        </span>
                        <flux:icon.chevron-right
                            variant="micro"
                            class="mt-0.5 size-4"
                            x-bind:class="selected === '{{ $area['key'] }}' ? 'text-pale-night-black/80 dark:text-pale-night-white/80' : 'text-pale-night-black/35 dark:text-pale-night-white/35'"
                        />
                    </button>
                @endforeach
            </div>
        </div>

        <div class="flex items-start gap-3 border-t border-pale-night-black/5 bg-pale-night-black/5 px-6 pt-4 pb-4.5 dark:border-white/10 dark:bg-black/10">
            <span class="bg-pale-night-green mt-1.5 size-2 shrink-0 rounded-full ring-4 ring-pale-night-green/15"></span>
            <div>
                <p class="text-[#5a8a1f] dark:text-pale-night-green mb-1 text-xs tracking-[0.2em] uppercase opacity-80">Currently Exploring</p>
                <p class="text-pale-night-black/70 dark:text-pale-night-white/70 text-sm">
                    Go and Kubernetes, and the new laravel-go.
                </p>
            </div>
        </div>
    </div>

    {{-- Detail panel --}}
    <div id="expertise-detail" :class="open && 'max-md:flex!'" class="flex min-w-0 flex-col max-md:hidden">
        @foreach ($areas as $area)
            <div
                role="tabpanel"
                id="expertise-panel-{{ $area['key'] }}"
                aria-labelledby="expertise-tab-{{ $area['key'] }}"
                x-show="selected === '{{ $area['key'] }}'"
                @unless ($loop->first) x-cloak @endunless
                class="relative flex flex-1 flex-col overflow-hidden rounded-3xl border border-pale-night-black/10 bg-white/60 p-6 ring-1 ring-inset ring-white/20 backdrop-blur-sm sm:p-10 dark:border-white/5 dark:bg-black/15 dark:ring-white/10"
            >
                <div class="font-brand -mx-6 -mt-6 mb-6 flex h-13 items-center gap-2 border-b border-pale-night-black/5 px-5 sm:-mx-10 sm:-mt-10 sm:mb-10 md:hidden dark:border-white/10">
                    <div class="h-3 w-3 rounded-full bg-[#ff5f56]"></div>
                    <div class="h-3 w-3 rounded-full bg-[#ffbd2e]"></div>
                    <div class="h-3 w-3 rounded-full bg-[#27c93f]"></div>
                    <span class="text-pale-night-black/50 dark:text-pale-night-white/50 ml-3 min-w-0 truncate text-sm">~/expertise/{{ $area['key'] }}</span>
                    <button
                        type="button"
                        x-on:click="showList()"
                        class="text-pale-night-black/80 hover:text-pale-night-black dark:text-pale-night-white/80 dark:hover:text-pale-night-white ml-auto flex shrink-0 cursor-pointer items-center gap-1 text-sm transition-colors"
                    >
                        <flux:icon.chevron-left variant="micro" class="size-4"/>
                        cd ..
                    </button>
                </div>
                <div class="grid gap-10 sm:grid-cols-[minmax(0,1fr)_12.5rem]">
                    <div>
                        <p class="{{ $area['accentClass'] }} mb-3 text-xs font-bold tracking-[0.2em] uppercase">{{ $area['eyebrow'] }}</p>
                        <h3 class="text-pale-night-black dark:text-pale-night-white mb-3 text-3xl leading-tight font-bold">{{ $area['title'] }}</h3>
                        <p class="text-pale-night-black/80 dark:text-pale-night-white/80 text-lg leading-7">{{ $area['description'] }}</p>
                    </div>
                    <div class="relative hidden h-44 self-center overflow-hidden opacity-80 sm:block" aria-hidden="true">
                        <x-dynamic-component :component="'expertise.'.$area['key']" :framed="true"/>
                    </div>
                </div>

                <dl class="mt-8 grid gap-x-10 gap-y-6 border-t border-pale-night-black/10 pt-7 sm:grid-cols-2 dark:border-white/6">
                    @foreach ($area['specs'] as $spec)
                        <div>
                            <dt class="text-pale-night-black dark:text-pale-night-white mb-1 text-base font-semibold">{{ $spec['title'] }}</dt>
                            <dd class="text-pale-night-black/60 dark:text-pale-night-white/60 text-base leading-6">{{ $spec['body'] }}</dd>
                        </div>
                    @endforeach
                </dl>

                <div class="mt-8">
                    <flux:modal.trigger name="{{ $area['modal'] }}">
                        <x-button
                            class="bg-pale-night-black/5 text-pale-night-black dark:bg-white/5 dark:text-pale-night-white ring-pale-night-black/10 dark:ring-white/20 hover:ring-transparent gap-2 {{ $area['buttonClass'] }}"
                            x-on:click="setTimeout(() => initExpertiseAnimations(), 100)"
                        >
                            {{ $area['cta'] }}
                            <flux:icon.arrow-right variant="micro" class="size-4"/>
                        </x-button>
                    </flux:modal.trigger>
                </div>

                <div class="font-brand -mx-6 -mb-6 mt-8 border-t border-pale-night-black/5 bg-pale-night-black/5 px-6 py-4 sm:-mx-10 sm:-mb-10 md:hidden dark:border-white/10 dark:bg-black/10">
                    <button
                        type="button"
                        x-on:click="showList()"
                        class="text-pale-night-black/80 hover:text-pale-night-black dark:text-pale-night-white/80 dark:hover:text-pale-night-white flex cursor-pointer items-center gap-2 text-sm transition-colors"
                    >
                        <flux:icon.chevron-left variant="micro" class="size-4"/>
                        <span><span class="text-[#5a8a1f] dark:text-pale-night-green">cd ..</span> back to all areas</span>
                    </button>
                </div>
            </div>
        @endforeach
    </div>
</div>
