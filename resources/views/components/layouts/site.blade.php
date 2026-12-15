@props([
    'title',
    'description',
    'canonical',
    'type' => 'website',
    'published' => null,
    'schema' => null,
])

@php
    $origin = rtrim((string) config('app.url'), '/');
    $image = $origin.'/images/og.png';
@endphp

<!DOCTYPE html>
<html
    lang="{{ str_replace('_', '-', app()->getLocale()) }}"
    x-data="{
        darkMode: document.documentElement.classList.contains('dark'),
        init() {
            this.$watch('darkMode', (val) => {
                document.documentElement.classList.toggle('dark', val);
            });
            document.documentElement.addEventListener('theme-system', (event) => {
                this.darkMode = event.detail;
            });
        },
    }"
    :class="{ dark: darkMode }"
>
<head>
    @include('partials.head', ['title' => $title])
    <meta name="description" content="{{ $description }}">
    <meta name="author" content="Brandon Hamm">
    <link rel="canonical" href="{{ $canonical }}">
    <meta property="og:type" content="{{ $type }}">
    <meta property="og:site_name" content="bhamm.dev">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:image" content="{{ $image }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="Brandon Hamm, Senior Product Engineer">
    @if (is_string($published) && $published !== '')
        <meta property="article:published_time" content="{{ $published }}">
    @endif
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $title }}">
    <meta name="twitter:description" content="{{ $description }}">
    <meta name="twitter:image" content="{{ $image }}">
    @if (is_array($schema))
        <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_UNESCAPED_UNICODE) !!}</script>
    @endif
    @isset($head)
        {{ $head }}
    @endisset
</head>
<body class="min-h-screen antialiased">
    <a href="#content" class="bg-pale-night-blue text-pale-night-black sr-only z-[100] px-4 py-3 font-medium focus:not-sr-only focus:fixed focus:top-3 focus:left-3">Skip to content</a>

    <div class="relative flex min-h-screen flex-col">
        <x-frame-rails origin="page"/>
        <x-header/>

        <main id="content" class="relative z-10 flex-1">
            {{ $slot }}
        </main>

        <x-footer/>
    </div>

    {{-- No Livewire component on these pages, so the script that carries Alpine is not injected on its own. --}}
    {!! \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts() !!}
    {!! str_replace('<script ', '<script defer ', app('flux')->scripts()) !!}
    @stack('scripts')
</body>
</html>
