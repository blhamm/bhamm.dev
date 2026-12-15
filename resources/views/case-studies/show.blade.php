<x-layouts.site
    :title="$study->title.' | Brandon Hamm'"
    :description="$study->description"
    :canonical="$study->url()"
    type="article"
    :published="$study->isoDate()"
    :schema="$study->schema()"
>
    @if ($study->sample)
        <x-sample-banner/>
    @endif

    <header class="border-b border-zinc-200 dark:border-frame">
        <div class="mx-auto flex w-full max-w-7xl items-center gap-3 px-4 py-3 font-brand text-xs sm:px-6 lg:px-8">
            <x-window-controls/>
            <span class="min-w-0 flex-1 truncate text-center text-pale-night-black/50 dark:text-pale-night-white/50">case-studies/{{ $study->slug }}.md</span>
            <a href="{{ route('case-studies.index') }}" class="shrink-0 text-pale-night-black/60 hover:text-pale-night-black dark:text-pale-night-white/60 dark:hover:text-pale-night-white">index</a>
        </div>
        <div class="mx-auto grid w-full max-w-7xl gap-8 px-4 py-12 sm:px-6 md:py-16 lg:grid-cols-12 lg:px-8 lg:py-20">
            <div class="lg:col-span-8">
                @if ($study->sample)
                    <p class="font-brand text-sm text-ink-blue dark:text-pale-night-blue">Sample case study</p>
                @endif
                <h1 class="font-brand mt-3 text-4xl leading-[1.05] font-semibold tracking-tight text-balance text-pale-night-black md:text-6xl dark:text-pale-night-white">{{ $study->title }}</h1>
            </div>
            <p class="self-end text-lg leading-7 text-pretty text-pale-night-black/80 lg:col-span-4 dark:text-pale-night-white/80">{{ $study->description }}</p>
        </div>
    </header>

    <dl class="mx-auto grid w-full max-w-7xl grid-cols-2 border-b border-zinc-200 lg:grid-cols-4 dark:border-frame">
        @foreach ([
            'Role' => $study->meta['role'],
            'Date' => $study->dateLabel(),
            'Stack' => count($study->meta['stack']) > 0 ? implode(', ', $study->meta['stack']) : null,
            'Outcome' => $study->meta['outcome'],
        ] as $label => $value)
            @if (is_string($value) && $value !== '')
                <div class="flex flex-col-reverse gap-1 border-zinc-200 px-4 py-6 odd:border-r sm:px-6 lg:border-r lg:border-b-0 lg:px-8 lg:py-8 lg:last:border-r-0 dark:border-frame">
                    <dt class="text-sm text-pale-night-black/60 dark:text-pale-night-white/60">{{ $label }}</dt>
                    <dd class="font-brand text-lg leading-6 font-semibold text-pretty text-pale-night-black dark:text-pale-night-white">{{ $value }}</dd>
                </div>
            @endif
        @endforeach
    </dl>

    @if ($lead !== '')
        <div class="mx-auto w-full max-w-7xl px-4 pt-12 sm:px-6 lg:px-8">
            <div class="case-body lg:ml-[41.666%] lg:max-w-[58%]">
                {!! $lead !!}
            </div>
        </div>
    @endif

    <div class="mx-auto w-full max-w-7xl px-4 pt-4 pb-20 sm:px-6 lg:px-8">
        @foreach ($sections as $section)
            <section id="{{ $section['id'] }}" class="grid scroll-mt-24 gap-4 border-t border-zinc-200 py-10 first:border-t-0 md:py-14 lg:grid-cols-12 lg:gap-10 dark:border-frame">
                <h2 class="text-xl font-semibold tracking-tight text-balance text-pale-night-black lg:sticky lg:top-24 lg:col-span-4 lg:font-brand lg:text-2xl lg:leading-snug lg:font-medium dark:text-pale-night-white">{{ $section['title'] }}</h2>
                <div class="case-body lg:col-span-7 lg:col-start-6">
                    {!! $section['html'] !!}
                </div>
            </section>
        @endforeach

        @if (count($sections) === 0 && $lead === '')
            <div class="case-body py-12">
                {!! $study->html !!}
            </div>
        @endif
    </div>

    @if (count($related) > 0)
        <aside class="border-t border-zinc-200 dark:border-frame">
            <div class="mx-auto w-full max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
                <h2 class="font-brand text-sm text-pale-night-black/60 dark:text-pale-night-white/60">Notes</h2>
                <ul class="mt-3 border-t border-zinc-200 dark:border-frame">
                    @foreach ($related as $post)
                        <li class="border-b border-zinc-200 dark:border-frame">
                            <a href="{{ $post->url() }}" class="group flex items-baseline justify-between gap-6 py-4">
                                <span class="text-lg font-medium text-pale-night-black group-hover:text-ink-blue dark:text-pale-night-white dark:group-hover:text-pale-night-blue">{{ $post->title }}</span>
                                <span class="shrink-0 font-brand text-sm text-pale-night-black/60 dark:text-pale-night-white/60">{{ $post->readingLabel() }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </aside>
    @endif
</x-layouts.site>
