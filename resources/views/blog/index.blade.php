@php
    $description = 'Notes on building and reading. Posts marked Sample are placeholders, not client work and not a record of an employer.';
@endphp

<x-layouts.site
    title="Blog | Brandon Hamm"
    :description="$description"
    :canonical="route('blog.index')"
    :schema="[
        '@context' => 'https://schema.org',
        '@type' => 'Blog',
        'name' => 'Field notes',
        'description' => $description,
        'url' => route('blog.index'),
        'inLanguage' => 'en',
        'author' => ['@type' => 'Person', 'name' => 'Brandon Hamm'],
    ]"
>
    <div class="mx-auto w-full max-w-7xl px-4 pt-14 pb-24 sm:px-6 md:pt-20 lg:px-8">
        <p class="font-brand text-sm">
            <span class="pr-2 text-[#0090f7]" aria-hidden="true">&gt;</span><span class="text-pale-night-black/60 dark:text-pale-night-white/60">blog</span>
        </p>
        <h1 class="mt-3 text-4xl font-bold tracking-tight text-balance text-pale-night-black md:text-5xl dark:text-pale-night-white">Field notes</h1>
        <p class="mt-5 max-w-xl text-lg leading-7 text-pretty text-pale-night-black/80 dark:text-pale-night-white/80">{{ $description }}</p>

        @if (count($posts) === 0)
            <p class="mt-16 border-t border-zinc-200 pt-8 font-brand text-sm text-pale-night-black/60 dark:border-frame dark:text-pale-night-white/60">Nothing published yet.</p>
        @else
            <ol class="mt-14 border-t border-zinc-200 dark:border-frame">
                @foreach ($posts as $post)
                    <li class="border-b border-zinc-200 dark:border-frame">
                        <a href="{{ $post->url() }}" class="group grid gap-3 py-8 md:grid-cols-[7.5rem_minmax(0,1fr)_4.5rem] md:items-baseline md:gap-8">
                            <time class="font-brand text-sm text-pale-night-black/60 dark:text-pale-night-white/60" datetime="{{ $post->isoDate() }}">{{ $post->date->format('Y.m.d') }}</time>
                            <div>
                                <h2 class="text-2xl font-semibold tracking-tight text-balance text-pale-night-black group-hover:text-ink-blue md:text-[1.75rem] dark:text-pale-night-white dark:group-hover:text-pale-night-blue">{{ $post->title }}</h2>
                                <p class="mt-2 max-w-2xl text-base leading-7 text-pretty text-pale-night-black/80 dark:text-pale-night-white/80">{{ $post->description }}</p>
                                @if ($post->sample || count($post->tags) > 0)
                                    <div class="mt-4 flex flex-wrap gap-2">
                                        @if ($post->sample)
                                            <x-tag subtle>Sample</x-tag>
                                        @endif
                                        @foreach ($post->tags as $tag)
                                            <x-tag subtle>{{ $tag }}</x-tag>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                            <p class="font-brand text-sm text-pale-night-black/60 md:text-right dark:text-pale-night-white/60">{{ $post->readingLabel() }}</p>
                        </a>
                    </li>
                @endforeach
            </ol>
        @endif
    </div>
</x-layouts.site>
