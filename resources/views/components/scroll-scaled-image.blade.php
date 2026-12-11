@props([
    'src' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?ixlib=rb-4.0.3&auto=format&fit=crop&w=2880&q=80',
    'alt' => 'Development Workspace',
    'srcset' => null,
    'sizes' => '100vw',
])

@php
    $maskId = 'mask-'.Str::random(8);
@endphp

<div
    x-data="{
        init() {
            const container = this.$refs.imgContainer;
            const wrapper = this.$el;
            const img = this.$refs.img;
            const maskText = this.$refs.maskText;
            const elephant = this.$refs.elephant;
            const elephantImg = this.$refs.elephantImg;
            const maskScale = { value: 1 };
            const maskFocus = { x: 1000, y: 500 };
            // Soles sit on the last opaque row of fast_elephant.webp (1963 / 1964).
            const FOOT_Y_RATIO = 1963 / 1964;
            const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            let lastMaskScale = Number.NaN;

            const setMaskTransform = () => {
                const value = Math.round(maskScale.value * 10000) / 10000;
                const fx = Math.round(maskFocus.x * 100) / 100;
                const fy = Math.round(maskFocus.y * 100) / 100;
                const key = `${value}:${fx}:${fy}`;
                if (key === lastMaskScale) return;
                lastMaskScale = key;
                maskText.setAttribute(
                    'transform',
                    `translate(1000 500) scale(${value}) translate(${-fx} ${-fy})`,
                );
            };

            // The I is a slab serif: its advance and serifs are much wider
            // than the vertical stem. textLength also parks that stem off the
            // center of its cell in WebKit, so the zoom has to target the
            // stem itself. Characters are placed explicitly across the same
            // width the word used to get from textLength.
            const layoutWord = (textEl, textWidth) => {
                if (!textEl) return null;
                const fontSize = parseFloat(textEl.getAttribute('font-size')) || 0;
                const family = getComputedStyle(textEl).fontFamily;
                const label = 'SHIP IT!';
                const chars = [...label];
                const sample = 200;
                const canvas = document.createElement('canvas');
                canvas.width = 400;
                canvas.height = 400;
                const ctx = canvas.getContext('2d', { willReadFrequently: true });
                ctx.fillStyle = '#fff';
                ctx.fillRect(0, 0, canvas.width, canvas.height);
                ctx.fillStyle = '#000';
                ctx.font = `900 ${sample}px ${family}`;
                ctx.fillText('I', 40, 300);
                const pixels = ctx.getImageData(0, 0, canvas.width, canvas.height).data;
                let stemRun = Infinity;
                let stemMid = 40;
                let top = null;
                let bot = null;
                for (let y = 0; y < canvas.height; y++) {
                    let left = null;
                    let right = null;
                    for (let x = 0; x < canvas.width; x++) {
                        if (pixels[(y * canvas.width + x) * 4] < 128) {
                            if (left === null) left = x;
                            right = x;
                        }
                    }
                    if (left === null) continue;
                    if (top === null) top = y;
                    bot = y;
                    const run = right - left + 1;
                    if (run < stemRun) {
                        stemRun = run;
                        stemMid = (left + right) / 2;
                    }
                }
                ctx.font = `900 ${fontSize}px ${family}`;
                const advances = chars.map((ch) => ctx.measureText(ch).width);
                const natural = advances.reduce((sum, w) => sum + w, 0) || textWidth || 1;
                const spread = textWidth / natural;
                let cursor = 1000 - textWidth / 2;
                const origins = advances.map((w) => {
                    const x = cursor;
                    cursor += w * spread;
                    return x;
                });
                const index = label.lastIndexOf('I');
                const stemW = (Number.isFinite(stemRun) ? stemRun : sample * 0.15) * (fontSize / sample);
                const stemH = (top === null ? sample * 0.7 : bot - top + 1) * (fontSize / sample);
                const stemOffset = (stemMid - 40) * (fontSize / sample);

                textEl.removeAttribute('textLength');
                textEl.removeAttribute('lengthAdjust');
                textEl.removeAttribute('dy');
                textEl.setAttribute('text-anchor', 'start');
                textEl.textContent = '';
                const ns = 'http://www.w3.org/2000/svg';
                chars.forEach((ch, i) => {
                    const span = document.createElementNS(ns, 'tspan');
                    span.setAttribute('x', origins[i]);
                    span.setAttribute('y', '500');
                    span.textContent = ch;
                    textEl.appendChild(span);
                });

                return {
                    x: origins[index] + stemOffset,
                    y: 500,
                    stemW,
                    stemH,
                };
            };

            const measureStem = () => {
                const text = maskText.querySelector('text');
                const svg = text?.ownerSVGElement;
                const placed = layoutWord(text, parseFloat(text?.dataset.textWidth) || 0);
                if (!text || !svg || !placed || !placed.stemW) {
                    return { scale: 24, x: 1000, y: 500 };
                }
                const ext = text.getNumberOfChars() > 5 ? text.getExtentOfChar(5) : null;
                const vb = svg.viewBox.baseVal;
                const fit = Math.max(svg.clientWidth / vb.width, svg.clientHeight / vb.height) || 1;
                const visW = svg.clientWidth / fit;
                const visH = svg.clientHeight / fit;
                const margin = 1.25;

                return {
                    scale: Math.max(visW / placed.stemW, visH / placed.stemH) * margin,
                    x: placed.x,
                    y: ext ? ext.y + ext.height / 2 : placed.y,
                };
            };

            const headerClearancePx = () => {
                const rem = parseFloat(getComputedStyle(document.documentElement).fontSize) || 16;
                return (window.innerWidth < 768 ? 4 : 10) * rem;
            };

            // Plant the image foot line on the bottom of the final-size SHIP IT glyphs.
            // Measured with the frame transform cleared, then shifted by the header-clearance
            // translate the container has settled to before the run starts. Scale and the
            // gallop use a bottom origin so neither one lifts the feet.
            // Size SHIP IT in viewBox units so the glyphs fill the frame
            // without the sides being sliced off. CSS px sizes ignore the
            // viewBox and clip to HIP IT once the frame is taller than it
            // is wide.
            const fitShipIt = () => {
                const w = container.clientWidth;
                const h = container.clientHeight;
                if (!w || !h) return;

                const scale = Math.max(w / 2000, h / 1000);
                const visibleW = w / scale;
                const visibleH = h / scale;
                const textWidth = Math.min(visibleW * 0.9, visibleH * 1.2);
                const fontSize = (textWidth / 5.2).toFixed(2);

                [maskText, this.$refs.maskMeasure].forEach((group) => {
                    const text = group?.querySelector('text');
                    if (!text) return;
                    text.setAttribute('font-size', fontSize);
                    text.dataset.textWidth = textWidth.toFixed(2);
                    layoutWord(text, parseFloat(text.dataset.textWidth));
                });
            };

            const alignElephantFeet = () => {
                fitShipIt();
                const measure = this.$refs.maskMeasure;
                if (!measure || !elephant || !elephantImg) return;
                const imageHeight = elephantImg.offsetHeight;
                if (!imageHeight) return;

                const previous = container.style.transform;
                container.style.transform = 'none';
                const textRect = measure.getBoundingClientRect();
                const wrapperRect = wrapper.getBoundingClientRect();
                container.style.transform = previous;

                if (!textRect.height) return;

                const textBottom = textRect.bottom - wrapperRect.top + headerClearancePx();
                elephant.style.top = `${textBottom - imageHeight * FOOT_Y_RATIO}px`;
            };

            const getStartScale = () => {
                const vw = window.innerWidth;
                const vh = window.innerHeight;

                // Use offsetWidth/Height to get untransformed layout dimensions
                // This prevents jitter during ScrollTrigger.refresh()
                const width = container.offsetWidth;
                const height = container.offsetHeight;

                return Math.max(vw / width, vh / height);
            };

            let currentDirection = 1;

            const settleFinale = () => {
                maskScale.value = 1;
                maskFocus.x = 1000;
                maskFocus.y = 500;
                lastMaskScale = Number.NaN;
                setMaskTransform();
                gsap.set(container, {
                    scale: 1,
                    y: window.innerWidth < 768 ? '4rem' : '10rem',
                    transformOrigin: 'top center',
                });
                gsap.set(img, { scale: 1, yPercent: 0 });
                gsap.set(elephant, { autoAlpha: 0 });
                alignElephantFeet();
            };

            if (reduceMotion) {
                settleFinale();
                elephantImg?.addEventListener('load', () => requestAnimationFrame(settleFinale));
                window.addEventListener('resize', () => requestAnimationFrame(settleFinale), { passive: true });
                return;
            }

            // Build the pin only once the finale is close, so a huge glyph is
            // not the LCP element while the visitor is still on the hero.
            // The zoom then starts inside the I stem instead of the P's counter.
            maskScale.value = 1;
            lastMaskScale = Number.NaN;
            fitShipIt();
            setMaskTransform();

            let finaleBooted = false;
            const bootFinale = () => {
            if (finaleBooted) return;
            finaleBooted = true;

            const tl = gsap.timeline({
                scrollTrigger: {
                    trigger: wrapper,
                    start: 'top top',
                    // About a screen and a half of pinned scroll, on every
                    // width. The old 175% / 350% run was most of the page.
                    end: () => `+=${Math.round(window.innerHeight * 1.5)}`,
                    // A short catch-up instead of 1:1. Safari moves scroll in whole
                    // pixels, and each pixel moves the elephant 2-3px, so a 1:1 scrub
                    // steps visibly as Lenis eases to a stop. 0.2s hides the steps
                    // without adding noticeable lag on top of Lenis.
                    scrub: 0.2,
                    pin: true,
                    pinSpacing: true,
                    invalidateOnRefresh: true,
                    anticipatePin: 1,
                    onUpdate: (self) => {
                        // Flip elephant orientation instantly on direction change without tween allocation / RAF desync
                        if (elephantImg && self.direction !== currentDirection) {
                            currentDirection = self.direction;
                            gsap.set(elephantImg, {
                                scaleX: currentDirection === -1 ? -1 : 1,
                            });
                        }
                    },
                },
            });

            // Initial states. Origin is the sole line so the 0.9 → 1.15 scale
            // grows upward and the feet stay on the mask.
            setMaskTransform();
            gsap.set(elephant, {
                autoAlpha: 0,
                transformOrigin: '50% 100%',
            });

            // The whole run is one transform on one element: x, scale and the
            // gallop squash. Safari repainted the image every frame when the
            // squash lived on the inner wrapper, which is not its own layer.
            const runEase = gsap.parseEase('power1.inOut');
            const renderRun = (progress) => {
                const eased = runEase(progress);
                const x = window.innerWidth * (1.2 - 2.4 * eased);
                const scale = 0.9 + 0.25 * eased;
                // Two full compressions over the run, matching the old 4-beat bob.
                const squash = 1 - 0.07 * (0.5 - 0.5 * Math.cos(progress * Math.PI * 4));
                elephant.style.transform = `translate3d(${x}px, 0, 0) scale(${scale}, ${scale * squash})`;
            };
            renderRun(0);

            // Phase 1: Framing zoom out (0.0 -> 0.8)
            tl.fromTo(
                container,
                {
                    scale: () => getStartScale(),
                    transformOrigin: 'top center',
                },
                {
                    scale: 1,
                    ease: 'power2.inOut',
                    duration: 0.8,
                },
                0,
            );

            tl.fromTo(
                img,
                {
                    scale: 2,
                    yPercent: -10,
                },
                {
                    scale: 1.2,
                    yPercent: 0,
                    ease: 'power2.inOut',
                    duration: 0.8,
                },
                0,
            );

            // Container downward translation for header clearance (0.0 -> 2.3)
            tl.fromTo(
                container,
                { y: 0 },
                {
                    y: () => (window.innerWidth < 768 ? '4rem' : '10rem'),
                    ease: 'power2.inOut',
                    duration: 2.3,
                },
                0,
            );

            // One clock for the fly-through. The camera leaves the stem during
            // the early scale-down and is centered by the midpoint; after that
            // only the scale changes. Glyph x positions are set once and never
            // tweened, so the word's spacing is the final spacing the whole time.
            const stem = measureStem();
            const flight = { p: 0 };
            maskScale.value = stem.scale;
            maskFocus.x = stem.x;
            maskFocus.y = stem.y;
            lastMaskScale = Number.NaN;
            const applyFlight = () => {
                const t = flight.p;
                // Most of the zoom happens before the midpoint. The camera
                // stays in the stem until that zoom has opened the word up,
                // then slides to center and is finished by the midpoint.
                // After that the scale just settles; nothing shifts sideways.
                const drop = t < 0.45
                    ? (1 - Math.pow(1 - t / 0.45, 2)) * 0.975
                    : 0.975 + ((t - 0.45) / 0.55) * 0.025;
                maskScale.value = stem.scale + (1 - stem.scale) * drop;
                let aim = 0;
                if (t >= 0.55) aim = 1;
                else if (t > 0.38) {
                    const u = (t - 0.38) / 0.17;
                    aim = u * u * (3 - 2 * u);
                }
                maskFocus.x = stem.x + (1000 - stem.x) * aim;
                maskFocus.y = stem.y + (500 - stem.y) * aim;
                setMaskTransform();
            };
            setMaskTransform();
            tl.to(flight, {
                p: 1,
                duration: 1.5,
                ease: 'none',
                immediateRender: false,
                onUpdate: applyFlight,
            }, 0.8);
            applyFlight();

            // Final image settling zoom (0.8 -> 2.3)
            tl.to(
                img,
                {
                    scale: 1,
                    ease: 'power2.inOut',
                    duration: 1.5,
                },
                0.8,
            );

            // Phase 3: Fast Elephant Running Animation (2.3 -> 3.8)
            // The container's header-clearance tween also ends at 2.3, so the
            // feet (aligned to that settled mask) don't chase a moving target.
            // Hold the timeline length even when the run is skipped so the mask
            // timing from the recent scroll work stays the same.
            tl.set(elephant, { autoAlpha: 0 }, 3.85);

            if (!reduceMotion) {
                tl.set(elephant, { autoAlpha: 1 }, 2.3);

                // A linear proxy drives renderRun; the ease is applied inside so
                // x, scale and the gallop share one progress value per frame.
                const run = { p: 0 };
                tl.to(
                    run,
                    {
                        p: 1,
                        duration: 1.5,
                        ease: 'none',
                        onUpdate: () => renderRun(run.p),
                    },
                    2.3,
                );

                tl.set(elephant, { autoAlpha: 0 }, 3.85);
            }

            const scheduleAlign = () => {
                requestAnimationFrame(alignElephantFeet);
            };
            elephantImg?.addEventListener('load', scheduleAlign);
            window.addEventListener('resize', scheduleAlign, { passive: true });

            // Plant the feet on the next frame. A delayed ScrollTrigger.refresh()
            // here rebuilt the pin spacer after first paint and shifted the
            // page while it was scrolling. app.js refreshes once on load.
            requestAnimationFrame(alignElephantFeet);
            alignElephantFeet();
            };

            const armFinale = () => {
                if (wrapper.getBoundingClientRect().top > window.innerHeight * 1.5) return;
                window.removeEventListener('scroll', armFinale);
                bootFinale();
            };
            window.addEventListener('scroll', armFinale, { passive: true });
            armFinale();
        },
    }"
    {{-- On wide screens the zoom-out is clipped to the frame rails, so the
         full-bleed start never runs across them. Vertically it is left open. --}}
    class="relative z-10 flex min-h-screen w-full flex-col items-center justify-start overflow-x-clip overflow-y-hidden min-[1360px]:[clip-path:inset(-100vh_calc((100%_-_80rem)/2_+_1px))]"
    {{ $attributes }}
>
    <div
        x-ref="imgContainer"
        class="ship-it-frame relative h-[60vh] w-[94%] max-w-7xl overflow-hidden bg-pale-night-white will-change-transform dark:bg-pale-night-black md:h-[80vh]"
    >
        <div class="absolute inset-px overflow-hidden">
            <img
                x-ref="img"
                src="{{ $src }}"
                @if ($srcset)
                    srcset="{{ $srcset }}"
                    sizes="{{ $sizes }}"
                @endif
                alt="{{ $alt }}"
                width="2048"
                height="1331"
                loading="lazy"
                decoding="async"
                class="h-full w-full object-cover"
            />
        </div>

        {{-- The Theme Background Mask --}}
        <div class="pointer-events-none absolute -inset-2 z-10" aria-hidden="true">
            <svg viewBox="0 0 2000 1000" preserveAspectRatio="xMidYMid slice" class="block h-full w-full overflow-visible" shape-rendering="geometricPrecision">
                <defs>
                    <mask
                        id="{{ $maskId }}"
                        maskUnits="userSpaceOnUse"
                        maskContentUnits="userSpaceOnUse"
                        x="-200"
                        y="-200"
                        width="2400"
                        height="1400"
                        style="mask-type: luminance;"
                    >
                        <rect x="-200" y="-200" width="2400" height="1400" fill="white" />
                        <g x-ref="maskText">
                            <text
                                x="1000"
                                y="500"
                                text-anchor="middle"
                                dy=".35em"
                                fill="black"
                                font-size="24"
                                font-weight="900"
                                style="
                                    font-family:
                                        ui-sans-serif,
                                        system-ui,
                                        -apple-system,
                                        BlinkMacSystemFont,
                                        'Segoe UI',
                                        Roboto,
                                        'Helvetica Neue',
                                        Arial,
                                        sans-serif;
                                "
                            >
                                SHIP IT!
                            </text>
                        </g>
                    </mask>
                </defs>
                {{-- currentColor resolves to the theme bg colors via Tailwind classes --}}
                <rect
                    x="-200"
                    y="-200"
                    width="2400"
                    height="1400"
                    fill="currentColor"
                    mask="url(#{{ $maskId }})"
                    class="text-pale-night-white dark:text-pale-night-black"
                />
                {{-- Same glyphs as the mask, unscaled, for measuring the final foot line. Hidden from paint. --}}
                <g x-ref="maskMeasure" opacity="0" pointer-events="none" aria-hidden="true">
                    <text
                        x="1000"
                        y="500"
                        text-anchor="middle"
                        dy=".35em"
                        font-size="24"
                        font-weight="900"
                        style="
                            font-family:
                                ui-sans-serif,
                                system-ui,
                                -apple-system,
                                BlinkMacSystemFont,
                                'Segoe UI',
                                Roboto,
                                'Helvetica Neue',
                                Arial,
                                sans-serif;
                        "
                    >
                        SHIP IT!
                    </text>
                </g>
            </svg>
        </div>

        <div class="from-pale-night-black/20 pointer-events-none absolute inset-0 bg-linear-to-t to-transparent"></div>

    </div>

    {{-- Fast PHP Elephant (Runs Right to Left across the screen as mask reaches final scale) --}}
    <div x-ref="elephant" class="pointer-events-none absolute left-0 z-30 opacity-0">
        {{-- Holds the badge and image. The run transform lives on the parent only. --}}
        <div x-ref="elephantBob" class="relative flex items-center">
            {{-- Fast, lightweight badge without backdrop-filter or continuous CSS animation overhead --}}
            <div class="absolute -top-10 -left-6 md:-top-12 md:-left-8 bg-white/95 dark:bg-pale-night-darker/95 border border-zinc-200/80 dark:border-zinc-700/80 shadow-lg font-brand text-pale-night-black dark:text-pale-night-white text-[13px] md:text-sm font-extrabold px-3.5 py-1.5 md:px-4 md:py-2 rounded-2xl whitespace-nowrap">
                🐘 WITH PHP!
            </div>
            <img
                x-ref="elephantImg"
                src="/images/fast_elephant.webp"
                srcset="/images/fast_elephant-768.webp 768w, /images/fast_elephant.webp 3024w"
                sizes="(min-width: 768px) 208px, 128px"
                width="3024"
                height="1964"
                decoding="async"
                loading="lazy"
                alt="Fast PHP Elephant"
                class="w-32 md:w-52 h-auto object-contain"
            />
        </div>
    </div>
</div>
