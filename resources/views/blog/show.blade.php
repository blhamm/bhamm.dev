<x-layouts.site
    :title="$post->title.' | Brandon Hamm'"
    :description="$post->description"
    :canonical="$post->url()"
    type="article"
    :published="$post->isoDate()"
    :schema="$post->schema()"
>
    <x-slot:head>
        <script>
            (function () {
                try {
                    if (localStorage.getItem('reading-font') === 'mono') {
                        document.documentElement.classList.add('reading-mono');
                    }
                    if (localStorage.getItem('reading-progress') === 'off') {
                        document.documentElement.dataset.readingProgress = 'off';
                    }
                } catch (e) {}
            })();
        </script>
    </x-slot:head>

    @if ($post->sample)
        <x-sample-banner/>
    @endif

    <article
        x-data="{
            progressOn: document.documentElement.dataset.readingProgress !== 'off',
            mono: document.documentElement.classList.contains('reading-mono'),
            percent: 0,
            scrolling: false,
            reduce: window.matchMedia('(prefers-reduced-motion: reduce)').matches,
            spinTimer: null,
            init() {
                this.measure();
                const measure = () => this.measure();
                window.addEventListener('scroll', measure, { passive: true });
                window.addEventListener('resize', measure, { passive: true });
            },
            measure() {
                const el = this.$refs.article;
                if (! el) return;
                const header = document.querySelector('header')?.offsetHeight ?? 64;
                const chrome = this.$refs.chrome?.offsetHeight ?? 0;
                const top = el.getBoundingClientRect().top + window.scrollY;
                const start = top - header - chrome;
                const end = top + el.offsetHeight - window.innerHeight;
                const span = Math.max(end - start, 1);
                const next = Math.min(100, Math.max(0, Math.round(((window.scrollY - start) / span) * 100)));
                if (! this.reduce && this.progressOn && next !== this.percent) {
                    this.scrolling = true;
                    clearTimeout(this.spinTimer);
                    this.spinTimer = setTimeout(() => { this.scrolling = false; }, 160);
                }
                this.percent = next;
            },
            setFont(mono) {
                this.mono = mono;
                document.documentElement.classList.toggle('reading-mono', mono);
                try { localStorage.setItem('reading-font', mono ? 'mono' : 'sans'); } catch (e) {}
            },
            toggleProgress() {
                this.progressOn = ! this.progressOn;
                if (this.progressOn) {
                    delete document.documentElement.dataset.readingProgress;
                } else {
                    document.documentElement.dataset.readingProgress = 'off';
                    this.scrolling = false;
                }
                try { localStorage.setItem('reading-progress', this.progressOn ? 'on' : 'off'); } catch (e) {}
            },
        }"
    >
        <header class="reading-column pt-12 md:pt-16">
            <a href="{{ route('blog.index') }}" class="font-brand text-sm text-pale-night-black/60 hover:text-pale-night-black dark:text-pale-night-white/60 dark:hover:text-pale-night-white">
                <span aria-hidden="true" class="pr-1.5">←</span>blog
            </a>
            <p class="mt-8 flex flex-wrap items-center gap-x-3 gap-y-1 font-brand text-xs text-pale-night-black/60 dark:text-pale-night-white/60">
                @if ($post->sample)
                    <span class="text-ink-blue dark:text-pale-night-blue">Sample</span>
                    <span aria-hidden="true">·</span>
                @endif
                <time datetime="{{ $post->isoDate() }}">{{ $post->dateLabel() }}</time>
                <span aria-hidden="true">·</span>
                <span>{{ $post->readingLabel(true) }}</span>
            </p>
            <h1 class="mt-3 text-[2rem] leading-[1.15] font-bold tracking-tight text-balance text-pale-night-black md:text-5xl dark:text-pale-night-white">{{ $post->title }}</h1>
            <p class="mt-5 text-lg leading-7 text-pretty text-pale-night-black/80 dark:text-pale-night-white/80">{{ $post->description }}</p>
            @if (count($post->tags) > 0)
                <div class="mt-5 flex flex-wrap gap-2">
                    @foreach ($post->tags as $tag)
                        <x-tag subtle>{{ $tag }}</x-tag>
                    @endforeach
                </div>
            @endif
        </header>

        <div x-ref="chrome" class="reading-chrome sticky top-16 z-40 mt-10 border-y border-zinc-200 bg-pale-night-white dark:border-frame dark:bg-pale-night-black">
            <div class="mx-auto flex h-12 max-w-7xl items-center gap-2 px-4 sm:gap-3 sm:px-6 lg:px-8">
                <div class="reading-progress-cluster flex min-w-0 flex-1 items-center gap-2 sm:gap-3" x-show="progressOn">
                    <span class="reading-spinner shrink-0" x-bind:class="scrolling && 'is-scrolling'" aria-hidden="true"></span>
                    <span class="w-11 shrink-0 text-right font-brand text-xs text-pale-night-black tabular-nums dark:text-pale-night-white" x-text="percent + '%'">0%</span>
                    <div
                        class="reading-track min-w-12 flex-1"
                        role="progressbar"
                        aria-label="Reading progress"
                        aria-valuemin="0"
                        aria-valuemax="100"
                        x-bind:aria-valuenow="percent"
                        x-bind:aria-valuetext="percent + ' percent'"
                    >
                        <div class="reading-fill" x-bind:style="'--p: ' + (percent / 100)"></div>
                    </div>
                </div>

                <div role="group" aria-label="Reading font" class="flex shrink-0 rounded-full p-0.5 ring-1 ring-inset ring-pale-night-black/15 dark:ring-white/20">
                    <button type="button" class="font-choice font-choice-sans h-8 cursor-pointer rounded-full px-2.5 font-sans text-xs" x-on:click="setFont(false)" x-bind:aria-pressed="mono ? 'false' : 'true'">Aa</button>
                    <button type="button" class="font-choice font-choice-mono h-8 cursor-pointer rounded-full px-2.5 font-brand text-xs" x-on:click="setFont(true)" x-bind:aria-pressed="mono ? 'true' : 'false'">Mono</button>
                </div>

                <button
                    type="button"
                    class="reading-progress-toggle h-8 shrink-0 cursor-pointer rounded-full px-2.5 font-brand text-xs"
                    x-on:click="toggleProgress()"
                    x-bind:aria-pressed="progressOn ? 'true' : 'false'"
                    x-bind:aria-label="progressOn ? 'Hide reading progress' : 'Show reading progress'"
                >
                    <span class="when-progress-on">Hide</span>
                    <span class="when-progress-off">Show</span>
                </button>
            </div>
        </div>

        <div x-ref="article" class="reading-column reading-body pt-10 pb-4">
            {!! $post->html !!}
        </div>
    </article>

    @if (count($others) > 0)
        <div class="reading-column border-t border-zinc-200 pt-8 pb-24 dark:border-frame">
            <h2 class="font-brand text-sm text-pale-night-black/60 dark:text-pale-night-white/60">More notes</h2>
            <ul class="mt-2">
                @foreach ($others as $other)
                    <li class="border-b border-zinc-200 dark:border-frame">
                        <a href="{{ $other->url() }}" class="group flex items-baseline justify-between gap-6 py-4">
                            <span class="font-medium text-pale-night-black group-hover:text-ink-blue dark:text-pale-night-white dark:group-hover:text-pale-night-blue">{{ $other->title }}</span>
                            <span class="shrink-0 font-brand text-sm text-pale-night-black/60 dark:text-pale-night-white/60">{{ $other->readingLabel() }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    @else
        <div class="pb-24"></div>
    @endif
</x-layouts.site>
