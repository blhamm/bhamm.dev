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
            'eyebrow' => 'Since Laravel 3.2',
            'headline' => 'A decade deep in Laravel',
            'description' => 'Lean Eloquent models, high-throughput queues and a clear sense of where the framework bends.',
            'specs' => [
                ['title' => 'Eloquent & Query Tuning', 'body' => 'Lean models, eager loading and the right indexes, so pages stay fast as tables grow.'],
                ['title' => 'Queues & Horizon', 'body' => 'Batched, retry-safe jobs that move millions of records a day without waking anyone up.'],
                ['title' => 'Testing with Pest', 'body' => 'Feature tests on every endpoint, so refactors and upgrades ship with confidence.'],
                ['title' => 'Upgrades & Packages', 'body' => 'Apps carried from Laravel 5 to the latest release without downtime, plus a couple of packages being battle-tested in real apps ahead of release.'],
            ],
            'tags' => ['Livewire', 'Volt', 'Flux', 'Reverb', 'Tenancy'],
            'accentClass' => 'text-ink-orange dark:text-orange-on-dark',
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
            'accentClass' => 'text-ink-amber dark:text-pale-night-yellow',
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
            'accentClass' => 'text-ink-rose dark:text-pale-night-red',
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
            'accentClass' => 'text-ink-green dark:text-pale-night-green',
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
        connector: { left: 0, height: 0, top: 0, size: 0, visible: false },
        hashSync: false,
        areaFromHash() {
            const match = (window.location.hash || '').match(/^#expertise\/([a-z0-9-]+)$/);
            if (!match || !this.keys.includes(match[1])) return null;
            return match[1];
        },
        applyAreaHash() {
            const key = this.areaFromHash();
            if (!key) return false;
            this.hashSync = true;
            this.selected = key;
            if (window.innerWidth < 1024) this.open = true;
            this.hashSync = false;
            return true;
        },
        writeAreaHash(key) {
            const next = '#expertise/' + key;
            if (window.location.hash === next) return;
            history.pushState({ expertise: key }, '', next);
        },
        init() {
            this.$watch('selected', (key) => {
                this.$nextTick(() => {
                    window.dispatchEvent(new CustomEvent('expertise:shown'));
                    requestAnimationFrame(() => this.updateConnector());
                });
                if (!this.hashSync) this.writeAreaHash(key);
            });
            new ResizeObserver(() => this.updateConnector()).observe(this.$root);
            document.fonts?.ready.then(() => this.updateConnector());
            if (this.applyAreaHash()) {
                const land = () => window.sectionScroll?.scrollToSection('expertise', { immediate: true });
                requestAnimationFrame(land);
                document.fonts?.ready.then(land);
                window.addEventListener('load', land, { once: true });
            }
            window.addEventListener('hashchange', () => this.applyAreaHash());
            window.addEventListener('popstate', () => {
                if (this.applyAreaHash()) return;
                if (window.location.hash !== '' && window.location.hash !== '#expertise') return;
                this.hashSync = true;
                this.open = false;
                this.selected = this.keys[0];
                this.hashSync = false;
            });
        },
        updateConnector() {
            if (window.innerWidth < 1024) {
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
            const rowOffset = offsetWithinRoot(row);
            const panelOffset = offsetWithinRoot(this.$refs.detail);
            const top = rowOffset.top;
            const size = row.offsetHeight;
            const animate = this.connector.visible && window.gsap && !window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            // The shared hairline sits one pixel left of the panel.
            Object.assign(this.connector, { left: panelOffset.left - 1, height: this.$root.offsetHeight, visible: true });

            if (animate) {
                window.gsap.to(this.connector, { top, size, duration: 0.45, ease: 'power3.inOut', overwrite: true });
            } else {
                Object.assign(this.connector, { top, size });
            }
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
            if (window.innerWidth >= 1024) return;
            this.open = true;
            this.$nextTick(() => this.scrollToTop());
        },
        showList() {
            this.open = false;
            this.$nextTick(() => this.scrollToTop());
        },
        swipe: null,
        stepArea(step) {
            const current = this.keys.indexOf(this.selected);
            this.selected = this.keys[(current + step + this.keys.length) % this.keys.length];
            this.$nextTick(() => {
                this.scrollToTop();
                this.slideIn(step);
            });
        },
        slideIn(step) {
            if (!window.gsap || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
            const panel = document.getElementById('expertise-panel-' + this.selected);
            window.gsap.fromTo(panel, { x: 28 * step, opacity: 0 }, { x: 0, opacity: 1, duration: 0.32, ease: 'power2.out', overwrite: true, clearProps: 'transform,opacity' });
        },
        swipeStart(event) {
            this.swipe = null;
            if (window.innerWidth >= 1024 || event.touches.length !== 1) return;
            const touch = event.touches[0];
            // The screen edges belong to the browser and the OS: iOS and Android swipe in from them for back and forward.
            if (touch.clientX < 24 || touch.clientX > window.innerWidth - 24) return;
            this.swipe = { x: touch.clientX, y: touch.clientY };
        },
        swipeEnd(event) {
            if (!this.swipe) return;
            const touch = event.changedTouches[0];
            const dx = touch.clientX - this.swipe.x;
            const dy = touch.clientY - this.swipe.y;
            this.swipe = null;
            // Clearly sideways only, so a scroll that drifts never flips the panel.
            if (Math.abs(dx) < 56 || Math.abs(dx) < Math.abs(dy) * 1.5) return;
            this.stepArea(dx < 0 ? 1 : -1);
        },
        scrollToTop() {
            if (this.$root.getBoundingClientRect().top >= 64) return;
            window.sectionScroll?.scrollToSection('expertise', { immediate: true });
        },
    }"
    class="relative z-10 mx-auto grid w-full max-w-7xl gap-px border-t border-zinc-200 bg-zinc-200 lg:grid-cols-[minmax(0,25rem)_minmax(0,1fr)] lg:grid-rows-[auto_1fr_auto] lg:gap-y-0 min-[1360px]:border-x dark:border-frame dark:bg-frame"
>
    {{-- Terminal list --}}
    <div :class="open && 'max-lg:hidden'" class="font-brand flex flex-col overflow-hidden bg-pale-night-white lg:col-start-1 lg:row-span-3 lg:grid lg:grid-rows-subgrid lg:overflow-visible dark:bg-pale-night-black">
        <div class="flex h-13 items-center gap-2 border-b border-zinc-200 px-5 dark:border-frame">
            <div class="h-3 w-3 rounded-full bg-[#ff5f56]"></div>
            <div class="h-3 w-3 rounded-full bg-[#ffbd2e]"></div>
            <div class="h-3 w-3 rounded-full bg-[#27c93f]"></div>
            <span class="text-pale-night-black/40 dark:text-pale-night-white/40 ml-auto text-[13px] lg:hidden">{{ count($areas) }} areas</span>
            <div class="ml-auto hidden items-center gap-1 lg:flex" aria-hidden="true" data-keyboard-hint>
                <button type="button" tabindex="-1" aria-label="Previous area" x-on:click="focusArea(-1)" :class="pressed === -1 && 'translate-y-px text-pale-night-black! shadow-none! dark:text-pale-night-white!'" class="inline-flex size-5 cursor-pointer items-center justify-center rounded-md border border-pale-night-black/15 bg-white/70 text-pale-night-black/70 shadow-[0_1px_0_rgba(0,0,0,0.08)] transition hover:text-pale-night-black dark:border-white/15 dark:bg-white/5 dark:text-pale-night-white/75 dark:shadow-[0_1px_0_rgba(0,0,0,0.4)] dark:hover:text-pale-night-white">
                    <flux:icon.arrow-up variant="micro" class="size-3"/>
                </button>
                <button type="button" tabindex="-1" aria-label="Next area" x-on:click="focusArea(1)" :class="pressed === 1 && 'translate-y-px text-pale-night-black! shadow-none! dark:text-pale-night-white!'" class="inline-flex size-5 cursor-pointer items-center justify-center rounded-md border border-pale-night-black/15 bg-white/70 text-pale-night-black/70 shadow-[0_1px_0_rgba(0,0,0,0.08)] transition hover:text-pale-night-black dark:border-white/15 dark:bg-white/5 dark:text-pale-night-white/75 dark:shadow-[0_1px_0_rgba(0,0,0,0.4)] dark:hover:text-pale-night-white">
                    <flux:icon.arrow-down variant="micro" class="size-3"/>
                </button>
                <span class="text-pale-night-black/60 dark:text-pale-night-white/60 ml-1 text-[13px]">to browse</span>
            </div>
        </div>

        <div class="flex flex-1 flex-col gap-1 pt-4 pb-3">
            <p class="text-pale-night-black/85 dark:text-pale-night-white/85 mx-6 mb-2.5 text-sm">
                <span class="text-ink-green dark:text-pale-night-green">~/expertise</span>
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
                        class="grid cursor-pointer grid-cols-[minmax(0,1fr)_1rem] items-start gap-x-3 px-6 py-2.5 text-left outline-none transition-colors not-aria-selected:hover:bg-pale-night-black/[2.5%] aria-selected:bg-pale-night-black/8 dark:not-aria-selected:hover:bg-white/[3.5%] dark:aria-selected:bg-white/10"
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
                            class="mt-0.5 size-4 lg:invisible"
                            x-bind:class="selected === '{{ $area['key'] }}' ? 'text-pale-night-black/80 dark:text-pale-night-white/80' : 'text-pale-night-black/35 dark:text-pale-night-white/35'"
                        />
                    </button>
                @endforeach
            </div>
        </div>

        <div data-exploring class="flex items-start gap-3 border-t border-zinc-200 bg-pale-night-black/[2.5%] px-6 pt-4 pb-4.5 lg:min-h-24 dark:border-frame dark:bg-black/10">
            <span class="bg-pale-night-green mt-1.5 size-2 shrink-0 rounded-full ring-4 ring-pale-night-green/15"></span>
            <div>
                <p class="text-ink-green dark:text-pale-night-green mb-1 text-[13px] tracking-[0.2em] uppercase dark:opacity-80">Currently Exploring</p>
                {{-- Terminal output with a resting cursor. The prompt hangs out into the gutter under the
                     dot, so the text itself lines up with the label. The link's hit area reaches 44px
                     through ::after, so it doesn't open up the tight lines. --}}
                <p class="text-pale-night-black/70 dark:text-pale-night-white/70 -ml-4 -indent-4 pl-4 text-sm leading-5">
                    <span aria-hidden="true" class="text-ink-green/70 dark:text-pale-night-green/60 inline-block w-4 indent-0">&gt;</span>Go, Kubernetes and Rust, plus <a href="https://pkg.go.dev/go.laravel.com" target="_blank" rel="noopener" class="relative text-pale-night-black underline decoration-pale-night-black/30 underline-offset-2 transition-colors after:absolute after:inset-x-0 after:-inset-y-3 after:content-[''] hover:decoration-current dark:text-pale-night-white dark:decoration-white/30">Laravel for Go</a>, the new official Go framework.<span aria-hidden="true" class="bg-ink-green/70 dark:bg-pale-night-green/70 ml-1 inline-block h-3.5 w-[7px] -translate-y-px align-middle indent-0"></span>
                </p>
            </div>
        </div>
    </div>

    {{-- Marker on the hairline between the list and the panel, level with the selected row (desktop) --}}
    <svg
        aria-hidden="true"
        x-show="connector.visible"
        x-cloak
        data-expertise-connector
        class="pointer-events-none absolute top-0 z-20 hidden w-[3px] -translate-x-px overflow-visible lg:block"
        :style="`left: ${connector.left}px; height: ${connector.height}px; color: ${colors[selected]}; transition: color 300ms ease-out;`"
        fill="none"
    >
        <rect x="0" :y="connector.top" width="3" :height="connector.size" fill="currentColor"/>
    </svg>

    {{-- Detail panel. On desktop every panel shares one cell and the unselected ones are only
         invisible, so the explorer keeps the tallest panel's height and the page below doesn't
         jump when switching areas. Phones show one panel at a time, so there they're display: none. --}}
    {{-- On phones a sideways swipe steps through the areas. touch-action hands horizontal moves to the swipe and keeps vertical scrolling and pinch zoom native. --}}
    <div
        x-ref="detail"
        id="expertise-detail"
        :class="open && 'max-lg:flex!'"
        x-on:touchstart.passive="swipeStart($event)"
        x-on:touchend="swipeEnd($event)"
        x-on:touchcancel="swipe = null"
        class="flex min-w-0 flex-col max-lg:hidden max-lg:touch-pan-y max-lg:touch-pinch-zoom max-lg:overflow-x-clip lg:col-start-2 lg:row-span-3 lg:grid lg:grid-rows-subgrid">
        @foreach ($areas as $area)
            {{-- Alpine leaves server-rendered classes in place, so the shown panel overrides them. --}}
            <div
                role="tabpanel"
                id="expertise-panel-{{ $area['key'] }}"
                aria-labelledby="expertise-tab-{{ $area['key'] }}"
                :class="selected === '{{ $area['key'] }}' ? 'max-lg:flex! lg:visible!' : 'max-lg:hidden! lg:invisible'"
                @class([
                    'relative flex flex-1 flex-col overflow-hidden bg-pale-night-white p-6 sm:p-10 lg:col-start-1 lg:row-span-3 lg:row-start-1 lg:grid lg:grid-rows-subgrid lg:overflow-visible lg:p-0 dark:bg-pale-night-black',
                    'max-lg:hidden lg:invisible' => ! $loop->first,
                ])
            >
                {{-- Path bar: with traffic lights and cd .. on phones; on desktop just the path, level with the list's bar. --}}
                <div class="font-brand -mx-6 -mt-6 mb-6 flex h-13 shrink-0 items-center gap-2 border-b border-zinc-200 px-5 sm:-mx-10 sm:-mt-10 sm:mb-10 lg:m-0 lg:px-10 dark:border-frame">
                    <div class="h-3 w-3 rounded-full bg-[#ff5f56] lg:hidden"></div>
                    <div class="h-3 w-3 rounded-full bg-[#ffbd2e] lg:hidden"></div>
                    <div class="h-3 w-3 rounded-full bg-[#27c93f] lg:hidden"></div>
                    <span class="text-pale-night-black/50 dark:text-pale-night-white/50 ml-3 min-w-0 truncate text-sm lg:ml-0">~/expertise/{{ $area['key'] }}</span>
                    <button
                        type="button"
                        x-on:click="showList()"
                        class="text-pale-night-black/80 hover:text-pale-night-black dark:text-pale-night-white/80 dark:hover:text-pale-night-white ml-auto flex shrink-0 cursor-pointer lg:hidden items-center gap-1 text-sm transition-colors"
                    >
                        <flux:icon.chevron-left variant="micro" class="size-4"/>
                        cd ..
                    </button>
                </div>
                <div class="lg:px-10 lg:pt-8 lg:pb-8">
                <div class="grid gap-6 sm:grid-cols-[minmax(0,1fr)_11rem] sm:gap-10">
                    <div>
                        <p class="{{ $area['accentClass'] }} mb-3 text-[13px] font-bold tracking-[0.2em] uppercase">{{ $area['eyebrow'] }}</p>
                        <h3 class="text-pale-night-black dark:text-pale-night-white mb-3 text-3xl leading-tight font-bold text-balance">{{ $area['headline'] }}</h3>
                        <p class="text-pale-night-black/80 dark:text-pale-night-white/80 text-lg leading-7">{{ $area['description'] }}</p>
                    </div>
                    <div class="relative order-first mx-auto size-32 self-center sm:order-none sm:mx-0 sm:size-40 sm:justify-self-end" aria-hidden="true" data-expertise-art>
                        <x-dynamic-component :component="'expertise.'.$area['key']"/>
                    </div>
                </div>

                <dl class="mt-8 grid gap-x-10 gap-y-6 border-t border-zinc-200 pt-7 sm:grid-cols-2 lg:mb-auto lg:gap-y-8 lg:pt-8 dark:border-frame">
                    @foreach ($area['specs'] as $spec)
                        <div>
                            <dt class="text-pale-night-black dark:text-pale-night-white mb-1 text-base font-semibold">{{ $spec['title'] }}</dt>
                            <dd class="text-pale-night-black/60 dark:text-pale-night-white/60 text-base leading-6">{{ $spec['body'] }}</dd>
                        </div>
                    @endforeach
                </dl>

                {{-- Ruled off right under the specs it belongs to, rather than in the bottom band. --}}
                <div class="mt-8 border-t border-zinc-200 pt-7 lg:pt-8 dark:border-frame" data-toolbox>
                    <p class="font-brand text-pale-night-black/60 dark:text-pale-night-white/60 mb-3 text-[13px] tracking-[0.2em] uppercase">Also in the toolbox</p>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($area['tags'] as $tag)
                            <x-tag subtle>{{ $tag }}</x-tag>
                        @endforeach
                    </div>
                </div>
                </div>

                {{-- Phones: step to the neighboring areas (wrapping around), or back to the list. --}}
                @php
                    $previousArea = $areas[($loop->index - 1 + $loop->count) % $loop->count];
                    $nextArea = $areas[($loop->index + 1) % $loop->count];
                @endphp
                <div data-expertise-steps class="font-brand -mx-6 -mb-6 mt-8 flex items-center justify-between gap-3 border-t border-zinc-200 bg-pale-night-black/[2.5%] px-3 py-1 text-sm sm:-mx-10 sm:-mb-10 sm:px-7 lg:hidden dark:border-frame dark:bg-black/10">
                    <button
                        type="button"
                        x-on:click="stepArea(-1)"
                        aria-label="Previous area: {{ $previousArea['title'] }}"
                        class="text-pale-night-black/80 hover:text-pale-night-black dark:text-pale-night-white/80 dark:hover:text-pale-night-white flex min-h-11 min-w-0 cursor-pointer items-center gap-1 px-3 transition-colors"
                    >
                        <flux:icon.chevron-left variant="micro" class="size-4 shrink-0"/>
                        <span class="truncate">{{ $previousArea['key'] }}</span>
                    </button>
                    <button
                        type="button"
                        x-on:click="showList()"
                        aria-label="Back to all areas"
                        class="text-ink-green dark:text-pale-night-green flex min-h-11 shrink-0 cursor-pointer items-center px-3"
                    >cd ..</button>
                    <button
                        type="button"
                        x-on:click="stepArea(1)"
                        aria-label="Next area: {{ $nextArea['title'] }}"
                        class="text-pale-night-black/80 hover:text-pale-night-black dark:text-pale-night-white/80 dark:hover:text-pale-night-white flex min-h-11 min-w-0 cursor-pointer items-center gap-1 px-3 transition-colors"
                    >
                        <span class="truncate">{{ $nextArea['key'] }}</span>
                        <flux:icon.chevron-right variant="micro" class="size-4 shrink-0"/>
                    </button>
                </div>
            </div>
        @endforeach
    </div>
</div>
