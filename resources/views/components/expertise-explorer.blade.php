@php
    /**
     * Expertise areas shown in the terminal list and the detail panel.
     *
     * @var array<int, array{key: string, title: string, summary: string, eyebrow: string, headline: string, description: string, specs: array<int, array{title: string, body: string}>, tags: array<int, string>, accentClass: string, accentColor: string}> $areas
     */
    $areas = [
        [
            'key' => 'laravel',
            'title' => 'Laravel & PHP',
            'summary' => 'Eloquent, queues & Pest',
            'eyebrow' => 'Primary Stack · Since Laravel 3.2',
            'headline' => 'A decade deep in Laravel',
            'description' => 'Lean Eloquent models, high-throughput queues and a clear sense of where the framework bends.',
            'specs' => [
                ['title' => 'Eloquent & Query Tuning', 'body' => 'Lean models, eager loading and the right indexes, so pages stay fast as tables grow.'],
                ['title' => 'Queues & Horizon', 'body' => 'Batched, retry-safe jobs that move millions of records a day without waking anyone up.'],
                ['title' => 'Testing with Pest', 'body' => 'Feature tests on every endpoint, so refactors and upgrades ship with confidence.'],
                ['title' => 'Upgrades & Packages', 'body' => 'Apps carried from Laravel 5 to the latest release without downtime, plus a couple of packages being battle-tested in real apps ahead of release.'],
            ],
            'tags' => ['Livewire', 'Volt', 'Flux', 'Reverb', 'Tenancy'],
            'accentClass' => 'text-blh-orange',
            'accentColor' => 'var(--color-blh-orange)',
        ],
        [
            'key' => 'api',
            'title' => 'API & Backend System Design',
            'summary' => 'OAuth2, event-driven, built for scale',
            'eyebrow' => 'Backend · APIs & Auth',
            'headline' => 'APIs that just work',
            'description' => 'Deep experience with OAuth2, event-driven architecture and backends designed to handle scale smoothly.',
            'specs' => [
                ['title' => 'Self-Documenting REST', 'body' => 'Clean endpoints, semantic HTTP and predictable behavior, so nobody digs through docs for a basic request.'],
                ['title' => 'OAuth2 & Security', 'body' => 'PKCE for SPAs and client credentials for services: data stays locked down without painful onboarding.'],
                ['title' => 'Async Workflows', 'body' => 'Heavy lifting moves to Redis-backed queues with smart retries, so nothing drops when traffic spikes.'],
                ['title' => 'Pragmatic Architecture', 'body' => 'Knowing when to cache and how systems degrade, and keeping things simple while they scale.'],
            ],
            'tags' => ['REST', 'OAuth', 'Redis', 'Event-Driven', 'JSON:API', 'Webhooks'],
            'accentClass' => 'text-blue-600 dark:text-pale-night-blue',
            'accentColor' => 'var(--color-pale-night-blue)',
        ],
        [
            'key' => 'database',
            'title' => 'Databases & Data Layer',
            'summary' => 'PostgreSQL, MySQL & Redis',
            'eyebrow' => 'Data Layer · SQL & Redis',
            'headline' => 'Databases that behave under load',
            'description' => 'From relational modeling in PostgreSQL to low-latency Redis caching, with a focus on query efficiency and data integrity.',
            'specs' => [
                ['title' => 'Relational Stores', 'body' => 'PostgreSQL, MySQL and SQLite for rock-solid ACID compliance and relational integrity.'],
                ['title' => 'Caching & In-Memory', 'body' => 'Redis for fast sessions, queues, rate limiting and real-time state.'],
                ['title' => 'Schemas That Scale', 'body' => 'Data models that grow naturally, without premature over-engineering.'],
                ['title' => 'Query Profiling', 'body' => 'Indexes that balance reads and writes, and slow queries caught before they become production fires.'],
            ],
            'tags' => ['PostgreSQL', 'MySQL', 'Redis', 'SQLite', 'Data Modeling', 'Optimization'],
            'accentClass' => 'text-amber-600 dark:text-pale-night-yellow',
            'accentColor' => 'var(--color-pale-night-yellow)',
        ],
        [
            'key' => 'observability',
            'title' => 'Observability & System Reliability',
            'summary' => 'Telemetry, logging & tracing',
            'eyebrow' => 'Reliability · SRE',
            'headline' => 'Catching issues before users do',
            'description' => 'Solid telemetry, structured logging and distributed tracing, so bottlenecks surface on a dashboard long before they surface in a support ticket.',
            'specs' => [
                ['title' => 'Metrics & Tracing', 'body' => 'Grafana dashboards and OTLP telemetry that follow requests across services.'],
                ['title' => 'Alerts That Matter', 'body' => 'Paging on real user pain, like error rates and latency spikes, not noisy CPU warnings.'],
                ['title' => 'Structured Logging', 'body' => 'Logs you can query, so production fires are diagnosed in seconds.'],
                ['title' => 'Deploy-Aware Dashboards', 'body' => 'Releases marked on every graph, so a regression is traced to the deploy that caused it within minutes.'],
            ],
            'tags' => ['Grafana', 'OTLP', 'Prometheus', 'Logging', 'Tracing'],
            'accentClass' => 'text-blh-red dark:text-pale-night-red',
            'accentColor' => 'var(--color-pale-night-red)',
        ],
        [
            'key' => 'devops',
            'title' => 'Deployment & Infrastructure',
            'summary' => 'Zero-downtime, automated releases',
            'eyebrow' => 'Delivery · CI/CD & IaC',
            'headline' => 'Shipping without downtime',
            'description' => 'Automated deployments, containerized environments and cloud infrastructure, so releases are predictable and reliable.',
            'specs' => [
                ['title' => 'Docker & CI/CD', 'body' => 'Multi-stage builds, artifact caching and GitHub Actions that catch bugs before staging.'],
                ['title' => 'Infrastructure as Code', 'body' => 'Ansible and Terraform keep dev and production in lockstep, with no drift.'],
                ['title' => 'Zero-Downtime Releases', 'body' => 'Automated deploys that make shipping routine, safe and completely boring.'],
                ['title' => 'Cloud Environments', 'body' => 'Containerized services on AWS that behave the same everywhere they run.'],
            ],
            'tags' => ['Docker', 'AWS', 'GitHub Actions', 'Ansible', 'Terraform', 'CI/CD'],
            'accentClass' => 'text-[#5a8a1f] dark:text-pale-night-green',
            'accentColor' => 'var(--color-pale-night-green)',
        ],
        [
            'key' => 'engineering',
            'title' => 'Engineering Standards & Craft',
            'summary' => 'Tests, types & clean history',
            'eyebrow' => 'Craft · Every Codebase',
            'headline' => 'Code you enjoy coming back to',
            'description' => 'SOLID principles where they help, strict static analysis, and Pest and PHPUnit tests treated as core design tools.',
            'specs' => [
                ['title' => 'Testing as Design', 'body' => 'Pest and PHPUnit specify behavior, so refactoring is fast and fearless.'],
                ['title' => 'Type Safety', 'body' => 'TypeScript on the front and strict PHPStan on the back, so the compiler catches it first.'],
                ['title' => 'Pragmatic SOLID', 'body' => 'Principles applied where they help the code, not as ceremony.'],
                ['title' => 'Clean History', 'body' => 'Commits that explain the why, and careful dependency management for a secure supply chain.'],
            ],
            'tags' => ['Testing', 'SOLID', 'PHPStan', 'TypeScript', 'Clean Code', 'Refactoring'],
            'accentClass' => 'text-purple-600 dark:text-pale-night-purple',
            'accentColor' => 'var(--color-pale-night-purple)',
        ],
        [
            'key' => 'frontend',
            'title' => 'Frontend Architecture & Design Systems',
            'summary' => 'Design systems, Vue & React',
            'eyebrow' => 'Interfaces · Design to Code',
            'headline' => 'Bridging design and code',
            'description' => 'Figma wireframes translated into pixel-perfect, accessible interfaces with Tailwind CSS and modern reactive components.',
            'specs' => [
                ['title' => 'Design Systems', 'body' => 'Reusable components, tokens and accessible patterns that give teams real leverage.'],
                ['title' => 'Vue, React & TypeScript', 'body' => 'Vue for clean SPAs, React when complexity demands it, and TypeScript across the board.'],
                ['title' => 'Figma to Code', 'body' => 'Design and code as one continuum, with pixel-perfect delivery built in from day one.'],
                ['title' => 'Accessible & Responsive', 'body' => 'Solid vanilla JS and modern CSS, so good layouts come naturally.'],
            ],
            'tags' => ['Vue', 'React', 'TypeScript', 'Tailwind', 'Figma', 'GSAP'],
            'accentClass' => 'text-cyan-700 dark:text-pale-night-teal',
            'accentColor' => 'var(--color-pale-night-teal)',
        ],
    ];
@endphp

<div
    x-data="{
        selected: '{{ $areas[0]['key'] }}',
        pressed: null,
        pressedTimer: null,
        open: false,
        keys: @js(array_column($areas, 'key')),
        colors: @js(array_column($areas, 'accentColor', 'key')),
        connector: { left: 0, width: 0, height: 0, y1: 0, y2: 0, visible: false },
        init() {
            this.$watch('selected', () => this.$nextTick(() => requestAnimationFrame(() => this.updateConnector())));
            new ResizeObserver(() => this.updateConnector()).observe(this.$root);
            document.fonts?.ready.then(() => this.updateConnector());
        },
        updateConnector() {
            if (window.innerWidth < 768) {
                this.connector.visible = false;
                return;
            }
            const offsetWithinRoot = (element) => {
                let top = 0, left = 0;
                for (let node = element; node && node !== this.$root; node = node.offsetParent) {
                    top += node.offsetTop + (node.offsetParent !== this.$root ? node.offsetParent?.clientTop ?? 0 : 0);
                    left += node.offsetLeft + (node.offsetParent !== this.$root ? node.offsetParent?.clientLeft ?? 0 : 0);
                }
                return { top, left };
            };
            const row = document.getElementById('expertise-tab-' + this.selected);
            const title = document.querySelector('#expertise-panel-' + this.selected + ' h3');
            const rowOffset = offsetWithinRoot(row);
            const panelOffset = offsetWithinRoot(this.$refs.detail);
            const rowRight = rowOffset.left + row.offsetWidth;
            const y1 = Math.round(rowOffset.top + row.offsetHeight / 2);
            const y2 = title
                ? Math.round(offsetWithinRoot(title).top + parseFloat(getComputedStyle(title).lineHeight) / 2)
                : y1;
            const animate = this.connector.visible && window.gsap && !window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            Object.assign(this.connector, { left: rowRight, width: panelOffset.left - rowRight, height: this.$root.offsetHeight, visible: true });

            if (animate) {
                window.gsap.to(this.connector, { y1, y2, duration: 0.45, ease: 'power3.inOut', overwrite: true });
            } else {
                Object.assign(this.connector, { y1, y2 });
            }
        },
        connectorPath() {
            const { width, y1, y2 } = this.connector;
            const lane = Math.round(width / 2);
            const rise = y2 - y1;

            if (Math.abs(rise) < 1) {
                return `M0 ${y1} H${width}`;
            }

            const radius = Math.min(16, Math.abs(rise) / 2, lane - 2);
            const direction = Math.sign(rise);

            return `M0 ${y1} H${lane - radius} Q${lane} ${y1} ${lane} ${y1 + direction * radius} V${y2 - direction * radius} Q${lane} ${y2} ${lane + radius} ${y2} H${width}`;
        },
        focusArea(step) {
            const current = this.keys.indexOf(this.selected);
            const next = step === 'first' ? 0 : step === 'last' ? this.keys.length - 1 : (current + step + this.keys.length) % this.keys.length;
            this.selected = this.keys[next];
            document.getElementById('expertise-tab-' + this.selected).focus();
            this.pressed = step;
            clearTimeout(this.pressedTimer);
            this.pressedTimer = setTimeout(() => this.pressed = null, 160);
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
            window.lenis ? window.lenis.scrollTo(this.$root, { offset: -80, immediate: true }) : window.scrollTo({ top: this.$root.getBoundingClientRect().top + window.scrollY - 80, behavior: 'instant' });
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
            <span class="text-pale-night-black/40 dark:text-pale-night-white/40 ml-auto text-xs md:hidden">{{ count($areas) }} areas</span>
            <div class="ml-auto hidden items-center gap-1 md:flex" aria-hidden="true" data-keyboard-hint>
                <button type="button" tabindex="-1" x-on:click="focusArea(-1)" :class="pressed === -1 && 'translate-y-px text-pale-night-black! shadow-none! dark:text-pale-night-white!'" class="inline-flex size-5 cursor-pointer items-center justify-center rounded-md border border-pale-night-black/15 bg-white/70 text-pale-night-black/70 shadow-[0_1px_0_rgba(0,0,0,0.08)] transition hover:text-pale-night-black dark:border-white/15 dark:bg-white/5 dark:text-pale-night-white/75 dark:shadow-[0_1px_0_rgba(0,0,0,0.4)] dark:hover:text-pale-night-white">
                    <flux:icon.arrow-up variant="micro" class="size-3"/>
                </button>
                <button type="button" tabindex="-1" x-on:click="focusArea(1)" :class="pressed === 1 && 'translate-y-px text-pale-night-black! shadow-none! dark:text-pale-night-white!'" class="inline-flex size-5 cursor-pointer items-center justify-center rounded-md border border-pale-night-black/15 bg-white/70 text-pale-night-black/70 shadow-[0_1px_0_rgba(0,0,0,0.08)] transition hover:text-pale-night-black dark:border-white/15 dark:bg-white/5 dark:text-pale-night-white/75 dark:shadow-[0_1px_0_rgba(0,0,0,0.4)] dark:hover:text-pale-night-white">
                    <flux:icon.arrow-down variant="micro" class="size-3"/>
                </button>
                <span class="text-pale-night-black/60 dark:text-pale-night-white/60 ml-1 text-xs">to browse</span>
            </div>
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
                        class="grid cursor-pointer grid-cols-[minmax(0,1fr)_1rem] items-start gap-x-3 rounded-lg px-3 py-2.5 text-left transition-colors focus:outline-none focus-visible:ring-1 focus-visible:ring-pale-night-black/20 dark:focus-visible:ring-white/20 hover:bg-pale-night-black/5 dark:hover:bg-white/5"
                        :class="selected === '{{ $area['key'] }}' && 'bg-pale-night-black/5 dark:bg-white/6'"
                    >
                        <span class="flex min-w-0 flex-col gap-0.5">
                            <span
                                class="text-base leading-5.5"
                                :class="selected === '{{ $area['key'] }}' ? 'font-semibold text-pale-night-black dark:text-pale-night-white' : 'font-medium text-pale-night-black/90 dark:text-pale-night-white/90'"
                            >{{ $area['title'] }}</span>
                            <span class="text-pale-night-black/60 dark:text-pale-night-white/60 text-sm leading-5">
                                <span class="text-pale-night-black/45 dark:text-pale-night-white/45">//</span> {{ $area['summary'] }}
                            </span>
                        </span>
                        <flux:icon.chevron-right
                            variant="micro"
                            class="mt-0.5 size-4 md:invisible"
                            x-bind:class="selected === '{{ $area['key'] }}' ? 'text-pale-night-black/80 dark:text-pale-night-white/80' : 'text-pale-night-black/35 dark:text-pale-night-white/35'"
                        />
                    </button>
                @endforeach
            </div>
        </div>

        <div data-exploring class="flex items-start gap-3 md:min-h-24 border-t border-pale-night-black/5 bg-pale-night-black/[2.5%] px-6 pt-4 pb-4.5 dark:border-white/10 dark:bg-black/10">
            <span class="bg-pale-night-green mt-1.5 size-2 shrink-0 rounded-full ring-4 ring-pale-night-green/15"></span>
            <div>
                <p class="text-[#5a8a1f] dark:text-pale-night-green mb-1 text-xs tracking-[0.2em] uppercase opacity-80">Currently Exploring</p>
                <p class="text-pale-night-black/70 dark:text-pale-night-white/70 text-sm">
                    Go, Kubernetes and Rust, plus <a href="https://pkg.go.dev/go.laravel.com" target="_blank" rel="noopener" class="text-pale-night-black dark:text-pale-night-white underline decoration-pale-night-black/30 underline-offset-2 transition-colors hover:decoration-current dark:decoration-white/30">Laravel for Go</a>, the new official Go framework.
                </p>
            </div>
        </div>
    </div>

    {{-- Connector from the selected row to the panel title, routed like a merge lane in a commit graph (desktop) --}}
    <svg
        aria-hidden="true"
        x-show="connector.visible"
        x-cloak
        data-expertise-connector
        class="pointer-events-none absolute top-0 z-20 hidden overflow-visible md:block"
        :style="`left: ${connector.left}px; width: ${connector.width}px; height: ${connector.height}px; color: ${colors[selected]}; transition: color 300ms ease-out;`"
        fill="none"
    >
        <defs>
            <linearGradient id="expertise-connector-glow" x1="0" x2="0" y1="0" y2="1">
                <stop offset="0" stop-color="currentColor" stop-opacity="0"/>
                <stop offset="0.35" stop-color="currentColor"/>
                <stop offset="0.65" stop-color="currentColor"/>
                <stop offset="1" stop-color="currentColor" stop-opacity="0"/>
            </linearGradient>
        </defs>
        <path :d="connectorPath()" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
        <circle cx="0" :cy="connector.y1" r="3.5" fill="currentColor"/>
        <rect :x="connector.width - 1" :y="connector.y2 - 32" width="2" height="64" rx="1" fill="url(#expertise-connector-glow)"/>
    </svg>

    {{-- Detail panel --}}
    <div x-ref="detail" id="expertise-detail" :class="open && 'max-md:flex!'" class="flex min-w-0 flex-col max-md:hidden">
        @foreach ($areas as $area)
            <div
                role="tabpanel"
                id="expertise-panel-{{ $area['key'] }}"
                aria-labelledby="expertise-tab-{{ $area['key'] }}"
                x-show="selected === '{{ $area['key'] }}'"
                @unless ($loop->first) x-cloak @endunless
                class="relative flex flex-1 flex-col overflow-hidden rounded-3xl border border-pale-night-black/10 bg-white/60 p-6 ring-1 ring-inset ring-white/20 backdrop-blur-sm sm:p-10 md:pt-8 dark:border-white/5 dark:bg-black/15 dark:ring-white/10"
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
                <div class="grid gap-6 sm:grid-cols-[minmax(0,1fr)_11rem] sm:gap-10">
                    <div>
                        <p class="{{ $area['accentClass'] }} mb-3 text-xs font-bold tracking-[0.2em] uppercase">{{ $area['eyebrow'] }}</p>
                        <h3 class="text-pale-night-black dark:text-pale-night-white mb-3 text-3xl leading-tight font-bold text-balance">{{ $area['headline'] }}</h3>
                        <p class="text-pale-night-black/80 dark:text-pale-night-white/80 text-lg leading-7">{{ $area['description'] }}</p>
                    </div>
                    <div class="relative order-first mx-auto size-32 self-center sm:order-none sm:mx-0 sm:size-40 sm:justify-self-end" aria-hidden="true" data-expertise-art>
                        <x-dynamic-component :component="'expertise.'.$area['key']"/>
                    </div>
                </div>

                <dl class="mt-8 grid gap-x-10 gap-y-6 border-t border-pale-night-black/10 pt-7 sm:grid-cols-2 md:my-auto md:gap-y-8 md:pt-8 dark:border-white/6">
                    @foreach ($area['specs'] as $spec)
                        <div>
                            <dt class="text-pale-night-black dark:text-pale-night-white mb-1 text-base font-semibold">{{ $spec['title'] }}</dt>
                            <dd class="text-pale-night-black/60 dark:text-pale-night-white/60 text-base leading-6">{{ $spec['body'] }}</dd>
                        </div>
                    @endforeach
                </dl>

                <div class="mt-8 md:-mx-10 md:mt-0 md:-mb-10 md:border-t md:border-pale-night-black/5 md:bg-pale-night-black/[2.5%] md:min-h-24 md:px-10 md:pt-4 md:pb-4.5 dark:md:border-white/10 dark:md:bg-black/10" data-toolbox>
                    <p class="font-brand text-pale-night-black/50 dark:text-pale-night-white/50 mb-2.5 text-xs tracking-[0.2em] uppercase">Also in the toolbox</p>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($area['tags'] as $tag)
                            <x-tag subtle>{{ $tag }}</x-tag>
                        @endforeach
                    </div>
                </div>

                <div class="font-brand -mx-6 -mb-6 mt-8 border-t border-pale-night-black/5 bg-pale-night-black/[2.5%] px-6 py-4 sm:-mx-10 sm:-mb-10 md:hidden dark:border-white/10 dark:bg-black/10">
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
