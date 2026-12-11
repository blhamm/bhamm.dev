@props(['speed' => 40])

{{-- A CSS animation runs on the compositor, so the strip keeps moving through
     main-thread work and costs nothing while it is off screen. It waits for
     the logos so the loop does not start before the track has its width. --}}
<div
    x-data="{
    init() {
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

        const content = this.$refs.content;
        const start = () => {
            if (this.$el.dataset.running) return;
            const clone = content.cloneNode(true);
            clone.removeAttribute('x-ref');
            clone.setAttribute('aria-hidden', 'true');
            this.$el.appendChild(clone);
            this.$el.dataset.running = 'true';
        };
        const pending = [...content.querySelectorAll('img')].filter((img) => !img.complete);

        if (pending.length === 0) {
            start();
            return;
        }

        let loaded = 0;
        pending.forEach((img) => {
            const done = () => ++loaded >= pending.length && start();
            img.addEventListener('load', done, { once: true });
            img.addEventListener('error', done, { once: true });
        });
    }
}"
    style="--marquee-duration: {{ $speed }}s"
    {{ $attributes->merge(['class' => 'marquee relative overflow-hidden w-full flex flex-row flex-nowrap']) }}
>
    <div x-ref="content" class="marquee-track flex shrink-0 flex-row flex-nowrap items-center gap-24 px-12">{{ $slot }}</div>
</div>
