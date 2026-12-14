<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />

<script>
    (function () {
        var stored = null;
        try { stored = localStorage.getItem('theme'); } catch (e) {}
        var media = window.matchMedia('(prefers-color-scheme: dark)');
        var explicit = stored === 'light' || stored === 'dark';
        document.documentElement.classList.toggle('dark', explicit ? stored === 'dark' : media.matches);
        media.addEventListener('change', function () {
            var current = null;
            try { current = localStorage.getItem('theme'); } catch (e) {}
            if (current === 'light' || current === 'dark') return;
            document.documentElement.classList.toggle('dark', media.matches);
            document.documentElement.dispatchEvent(new CustomEvent('theme-system', { detail: media.matches }));
        });
    })();
</script>

{{-- A screen height that holds still. Safari keeps svh fixed as its bars slide, but iOS Firefox
     (and any browser that resizes the page itself for its toolbar) makes svh follow the live
     height, so the hero, the particles and the SHIP IT pin grew and shrank mid-scroll and moved
     everything below them. Measure 100svh once and hold it until the width changes (a rotation);
     a desktop window still follows every resize. Where svh already holds, this is the same value. --}}
<script>
    (function () {
        var root = document.documentElement;
        var finePointer = window.matchMedia('(hover: hover) and (pointer: fine)');
        var lastWidth = 0;
        function measure() {
            var width = window.innerWidth;
            if (width === lastWidth && !finePointer.matches) return;
            lastWidth = width;
            var probe = document.createElement('div');
            probe.style.cssText = 'position:absolute;top:0;left:0;width:0;height:100svh;visibility:hidden;pointer-events:none';
            root.appendChild(probe);
            var height = probe.getBoundingClientRect().height || window.innerHeight;
            root.removeChild(probe);
            root.style.setProperty('--stable-svh', height + 'px');
        }
        measure();
        window.addEventListener('resize', measure);
    })();
</script>

@stack('styles')

<title>{{ $title ?? config('app.name') }}</title>
<meta name="apple-mapkit-token" content="{{ config('services.apple.mapkit_token') }}">

<link rel="icon" href="/favicon.ico" sizes="any" />
<link rel="icon" href="/favicon.svg" type="image/svg+xml" />
<link rel="apple-touch-icon" href="/apple-touch-icon.png" />
<link rel="help" type="text/markdown" href="/llms.txt" />

{{-- Brand face is on the hero. Preload the subset so it does not wait behind the CSS. --}}
<link rel="preload" href="{{ Vite::asset('resources/fonts/Iosevka-Latin.woff2') }}" as="font" type="font/woff2" crossorigin>

@vite(['resources/css/app.css', 'resources/js/app.js'])
