@php
    $description = 'Project stories, told as a spec rather than an essay. Anything marked Sample is a pattern for the page, not a client and not an employer.';
@endphp

<x-layouts.site
    title="Case Studies | Brandon Hamm"
    :description="$description"
    :canonical="route('case-studies.index')"
    :schema="[
        '@context' => 'https://schema.org',
        '@type' => 'CollectionPage',
        'name' => 'Case studies',
        'description' => $description,
        'url' => route('case-studies.index'),
        'inLanguage' => 'en',
        'author' => ['@type' => 'Person', 'name' => 'Brandon Hamm'],
    ]"
>
    <div class="mx-auto w-full max-w-7xl px-4 pt-14 pb-24 sm:px-6 md:pt-20 lg:px-8">
        <p class="font-brand text-sm">
            <span class="pr-2 text-[#0090f7]" aria-hidden="true">&gt;</span><span class="text-pale-night-black/60 dark:text-pale-night-white/60">case-studies</span>
        </p>
        <h1 class="font-brand mt-4 text-4xl leading-[1.05] font-semibold tracking-tight text-balance text-pale-night-black md:text-6xl dark:text-pale-night-white">Selected work</h1>
        <p class="mt-5 max-w-2xl text-lg leading-7 text-pretty text-pale-night-black/80 dark:text-pale-night-white/80">{{ $description }}</p>

        @if (count($studies) === 0)
            <p class="mt-16 font-brand text-sm text-pale-night-black/60 dark:text-pale-night-white/60">Nothing published yet.</p>
        @else
            <div class="mt-12 space-y-8">
                @foreach ($studies as $study)
                    <a href="{{ $study->url() }}" class="group block border border-zinc-200 transition-colors hover:border-pale-night-black/30 focus-visible:outline-offset-4 dark:border-frame dark:hover:border-white/25">
                        <div class="flex items-center gap-3 border-b border-zinc-200 px-4 py-3 font-brand text-xs sm:px-5 dark:border-frame">
                            <x-window-controls/>
                            <span class="min-w-0 flex-1 truncate text-center text-pale-night-black/50 dark:text-pale-night-white/50">case-studies/{{ $study->slug }}.md</span>
                            <time class="shrink-0 text-pale-night-black/50 dark:text-pale-night-white/50" datetime="{{ $study->isoDate() }}">{{ $study->date->format('Y.m.d') }}</time>
                        </div>
                        <div class="grid gap-6 px-4 py-7 sm:px-6 md:grid-cols-[auto_minmax(0,1fr)] md:gap-10 md:py-10 lg:px-8">
                            <p class="font-brand text-5xl leading-none text-pale-night-black/15 md:text-7xl dark:text-white/15" aria-hidden="true">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</p>
                            <div>
                                <div class="flex flex-wrap items-center gap-3">
                                    @if ($study->sample)
                                        <x-tag subtle>Sample</x-tag>
                                    @endif
                                </div>
                                <h2 class="mt-3 text-3xl font-bold tracking-tight text-balance text-pale-night-black group-hover:text-ink-blue md:text-5xl dark:text-pale-night-white dark:group-hover:text-pale-night-blue">{{ $study->title }}</h2>
                                <p class="mt-4 max-w-2xl text-lg leading-7 text-pretty text-pale-night-black/80 dark:text-pale-night-white/80">{{ $study->description }}</p>
                                <dl class="mt-8 grid gap-6 border-t border-zinc-200 pt-6 sm:grid-cols-3 dark:border-frame">
                                    @if ($study->meta['role'])
                                        <div class="flex flex-col-reverse gap-1">
                                            <dt class="text-sm text-pale-night-black/60 dark:text-pale-night-white/60">Role</dt>
                                            <dd class="font-brand text-lg leading-6 font-semibold text-pale-night-black dark:text-pale-night-white">{{ $study->meta['role'] }}</dd>
                                        </div>
                                    @endif
                                    @if (count($study->meta['stack']) > 0)
                                        <div class="flex flex-col-reverse gap-1">
                                            <dt class="text-sm text-pale-night-black/60 dark:text-pale-night-white/60">Stack</dt>
                                            <dd class="font-brand text-lg leading-6 font-semibold text-pale-night-black dark:text-pale-night-white">{{ implode(', ', $study->meta['stack']) }}</dd>
                                        </div>
                                    @endif
                                    @if ($study->meta['outcome'])
                                        <div class="flex flex-col-reverse gap-1">
                                            <dt class="text-sm text-pale-night-black/60 dark:text-pale-night-white/60">Outcome</dt>
                                            <dd class="font-brand text-lg leading-6 font-semibold text-pretty text-pale-night-black dark:text-pale-night-white">{{ $study->meta['outcome'] }}</dd>
                                        </div>
                                    @endif
                                </dl>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</x-layouts.site>
