@props(['origin' => 'hero'])

{{-- Two hairlines down the page at the content column's edges, framing it the
     way blueprint-style sites do. On the home page they start under the
     full-screen hero. Interior pages start them under the header, which draws
     its own pair so they run on through the nav. Wide screens only, where they
     clear the cards; behind the content, so opaque sections cover them. --}}
<div aria-hidden="true" @class([
    'pointer-events-none absolute bottom-0 left-1/2 z-0 hidden w-full max-w-7xl -translate-x-1/2 border-x border-zinc-200 min-[1360px]:block dark:border-frame',
    'top-[100vh]' => $origin === 'hero',
    'top-16' => $origin === 'page',
])></div>
