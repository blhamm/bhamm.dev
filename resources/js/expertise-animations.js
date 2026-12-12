import gsap from 'gsap';

/**
 * Expertise artwork. Each scene runs only while its panel is on screen and is
 * rebuilt from scratch when it comes back, so switching tabs replays the intro.
 * Static markup is the finished frame, so reduced motion simply skips this.
 */
const reduceMotionQuery = window.matchMedia?.('(prefers-reduced-motion: reduce)');
const running = new WeakMap();
const onScreen = new Set();
let observer = null;

/*
 * On desktop every panel stays laid out, stacked in one cell so the explorer
 * keeps the tallest panel's height, and the unselected ones are only
 * visibility: hidden. They still intersect, so a scene runs only while its
 * panel is both on screen and shown.
 */
const isShown = (container) => getComputedStyle(container).visibility !== 'hidden';

function sync(container) {
    const shouldRun = onScreen.has(container) && isShown(container) && !reduceMotionQuery?.matches;

    if (shouldRun === running.has(container)) {
        return;
    }

    running.get(container)?.();
    running.delete(container);

    const svg = container.querySelector('svg');

    if (shouldRun && svg) {
        running.set(container, startScene(svg, scenes[container.dataset.type]));
    }
}

const scenes = {
    laravel: animateLaravel,
    api: animateApi,
    database: animateDatabase,
    observability: animateObservability,
    devops: animateDevOps,
    engineering: animateEngineering,
    frontend: animateFrontend,
};

export function initExpertiseAnimations() {
    if (!observer) {
        observer = new IntersectionObserver((entries) => {
            entries.forEach(({ target, isIntersecting }) => {
                isIntersecting ? onScreen.add(target) : onScreen.delete(target);
                sync(target);
            });
        }, { threshold: 0.05 });

        // The explorer fires this after switching panels: stops the one hidden, and
        // starts the one shown from scratch, so its intro replays.
        window.addEventListener('expertise:shown', () => onScreen.forEach(sync));
    }

    document.querySelectorAll('.expertise-animation-container:not([data-observed])').forEach((container) => {
        container.setAttribute('data-observed', 'true');
        observer.observe(container);
    });
}

/**
 * Runs a scene inside a GSAP context and returns a stop function that kills
 * every tween and reverts inline styles back to the static frame.
 */
function startScene(svg, build) {
    if (!build) {
        return () => {};
    }

    let alive = true;
    const ctx = gsap.context(() => {}, svg);
    ctx.add(() => build(svg, () => alive, (fn) => ctx.add(fn)));

    return () => {
        alive = false;
        ctx.revert();
    };
}

/** Repeats a timeline factory forever, re-rolling any random choices each pass. */
function loop(isAlive, add, factory) {
    const next = () => {
        if (isAlive()) {
            add(() => factory().eventCallback('onComplete', next));
        }
    };
    next();
}

/** Tweens a dot along an SVG path, reversed when asked. */
function travel(dot, path, { duration = 0.7, reverse = false, ease = 'power1.inOut' } = {}) {
    const length = path.getTotalLength();
    const state = { t: 0 };

    return gsap.to(state, {
        t: 1,
        duration,
        ease,
        onUpdate: () => {
            const point = path.getPointAtLength(length * (reverse ? 1 - state.t : state.t));
            dot.setAttribute('cx', point.x);
            dot.setAttribute('cy', point.y);
        },
    });
}

const pick = (list) => list[Math.floor(Math.random() * list.length)];

function animateLaravel(svg, isAlive, add) {
    const edges = svg.querySelectorAll('.lv-edge');
    const glints = svg.querySelectorAll('.lv-glint');
    const vertices = svg.querySelectorAll('.lv-vertex');

    gsap.timeline()
        .fromTo(edges, { strokeDasharray: '1 2', strokeDashoffset: 1.02 }, { strokeDashoffset: 0, duration: 0.45, stagger: 0.045, ease: 'power2.out' })
        .from(vertices, { scale: 0, transformOrigin: 'center', duration: 0.4, stagger: 0.08, ease: 'back.out(3)' }, '-=0.4');

    loop(isAlive, add, () => gsap.timeline({ delay: 1.6 })
        .to(glints, { opacity: 0.9, duration: 0.25, stagger: 0.035, ease: 'sine.out' })
        .to(glints, { opacity: 0, duration: 0.6, stagger: 0.035, ease: 'sine.in' }, 0.25)
        .to(vertices, { scale: 1.6, transformOrigin: 'center', duration: 0.3, stagger: 0.1, yoyo: true, repeat: 1, ease: 'sine.inOut' }, 0.2));
}

function animateApi(svg, isAlive, add) {
    const inbound = [...svg.querySelectorAll('.api-in')];
    const outbound = [...svg.querySelectorAll('.api-out')];
    const clients = [...svg.querySelectorAll('.api-client')];
    const services = [...svg.querySelectorAll('.api-service')];
    const ring = svg.querySelector('.api-gateway-ring');
    const lock = svg.querySelector('.api-lock');
    const packets = svg.querySelectorAll('.api-packet');
    const responses = svg.querySelectorAll('.api-response');

    gsap.from([...clients, ...services], { opacity: 0, x: (i) => (i < 3 ? -8 : 8), duration: 0.5, stagger: 0.05, ease: 'power2.out' });

    const request = (packet, response) => () => {
        const lane = Math.floor(Math.random() * 3);
        const target = Math.floor(Math.random() * 3);

        return gsap.timeline({ delay: gsap.utils.random(0.2, 0.9) })
            .set(packet, { opacity: 1 })
            .to(clients[lane], { scale: 1.25, transformOrigin: 'center', duration: 0.15, yoyo: true, repeat: 1 }, 0)
            .add(travel(packet, inbound[lane]), 0)
            .fromTo(ring, { opacity: 0.9, scale: 0.9, transformOrigin: 'center' }, { opacity: 0, scale: 1.12, duration: 0.5, ease: 'power2.out' })
            .to(lock, { y: -1.5, duration: 0.12, yoyo: true, repeat: 1 }, '<')
            .add(travel(packet, outbound[target]), '<0.1')
            .set(packet, { opacity: 0 })
            .to(services[target], { scale: 1.12, transformOrigin: 'center', duration: 0.15, yoyo: true, repeat: 1 })
            .set(response, { opacity: 1 }, '<')
            .add(travel(response, outbound[target], { reverse: true, duration: 0.6 }), '<')
            .add(travel(response, inbound[lane], { reverse: true, duration: 0.6 }))
            .set(response, { opacity: 0 });
    };

    loop(isAlive, add, request(packets[0], responses[0]));
    add(() => gsap.delayedCall(1.1, () => loop(isAlive, add, request(packets[1], responses[1]))));
}

function animateDatabase(svg, isAlive, add) {
    const bands = svg.querySelectorAll('.db-band');
    const leds = svg.querySelectorAll('.db-led');
    const route = svg.querySelector('.db-route');
    const ring = svg.querySelector('.db-cache-ring');
    const query = svg.querySelector('.db-query');

    gsap.to(route, { strokeDashoffset: -12, duration: 1, repeat: -1, ease: 'none' });

    const flash = () => ({ opacity: 0.9, scale: 0.92, transformOrigin: 'center' });

    loop(isAlive, add, () => {
        const hit = Math.random() < 0.55;
        const tl = gsap.timeline({ delay: 0.5 })
            .fromTo(query, { attr: { cx: 133, cy: -4 }, opacity: 0 }, { attr: { cy: 46 }, opacity: 1, duration: 0.6, ease: 'power2.in' })
            .fromTo(ring, flash(), { opacity: 0, scale: 1.1, duration: 0.45, ease: 'power2.out' });

        if (hit) {
            return tl.to(query, { attr: { cy: -4 }, opacity: 0, duration: 0.5, ease: 'power2.out' }, '<0.1');
        }

        return tl
            .add(travel(query, route, { duration: 0.7 }), '<0.05')
            .to(query, { attr: { cy: 60 }, opacity: 0, duration: 0.3, ease: 'power1.in' })
            .to(bands, { opacity: 1, duration: 0.18, stagger: 0.16, ease: 'none' })
            .to(leds, { opacity: 1, scale: 1.6, transformOrigin: 'center', duration: 0.18, stagger: 0.16, yoyo: true, repeat: 1 }, '<')
            .to(bands, { opacity: 0, duration: 0.4, stagger: 0.12 }, '>-0.1')
            .set(query, { opacity: 1, attr: { cx: 64, cy: 38 } })
            .add(travel(query, route, { reverse: true, duration: 0.7 }))
            .fromTo(ring, flash(), { opacity: 0, scale: 1.1, duration: 0.45, ease: 'power2.out' })
            .to(query, { attr: { cx: 133, cy: -4 }, opacity: 0, duration: 0.5, ease: 'power2.out' }, '<');
    });
}

function animateObservability(svg, isAlive, add) {
    const series = svg.querySelector('.obs-series');
    const live = svg.querySelector('.obs-live-ring');
    const spans = svg.querySelectorAll('.obs-span');

    gsap.to(series, { x: -120, duration: 7, repeat: -1, ease: 'none' });
    gsap.fromTo(live, { scale: 1, opacity: 0.6, transformOrigin: 'center' }, { scale: 2.6, opacity: 0, duration: 1.4, repeat: -1, ease: 'power1.out' });

    loop(isAlive, add, () => gsap.timeline()
        .fromTo(spans, { scaleX: 0, opacity: 1, transformOrigin: 'left center' }, { scaleX: 1, duration: 0.7, stagger: 0.3, ease: 'power2.out' })
        .to(spans, { opacity: 0.35, duration: 0.5, stagger: 0.05 }, '+=2.2')
        .to(spans, { opacity: 0, duration: 0.3 }, '+=0.3'));
}

function animateDevOps(svg, isAlive, add) {
    const segments = [...svg.querySelectorAll('.ops-segment')];
    const fills = [...svg.querySelectorAll('.ops-stage-fill')];
    const checks = [...svg.querySelectorAll('.ops-check')];
    const pods = [...svg.querySelectorAll('.ops-pod')];
    const oldPods = pods.map((pod) => pod.querySelector('.ops-pod-old'));
    const newPods = pods.map((pod) => pod.querySelector('.ops-pod-new'));

    // One step, then the next. 0.28s line, 0.22s circle, 0.16s check,
    // four stages, about 2.64s before the deploy.
    const lineStep = 0.28;
    const circleStep = 0.22;
    const checkStep = 0.16;

    loop(isAlive, add, () => {
        const tl = gsap.timeline()
            .set(segments, { strokeDasharray: '1 2', strokeDashoffset: 1.02 })
            .set(fills, { scale: 0, transformOrigin: 'center' })
            .set(checks, { strokeDasharray: '1 2', strokeDashoffset: 1.02 })
            .set(oldPods, { opacity: 1 })
            .set(newPods, { opacity: 0, scale: 0.6, transformOrigin: 'center' });

        segments.forEach((segment, i) => {
            tl.to(segment, { strokeDashoffset: 0, duration: lineStep, ease: 'none' })
                .to(fills[i], { scale: 1, duration: circleStep, ease: 'back.out(2)' })
                .to(checks[i], { strokeDashoffset: 0, duration: checkStep, ease: 'power1.out' });
        });

        pods.forEach((_, i) => {
            tl.to(oldPods[i], { opacity: 0, scale: 0.8, transformOrigin: 'center', duration: 0.3, ease: 'power2.in' }, i === 0 ? '+=0.2' : '>-0.05')
                .to(newPods[i], { opacity: 1, scale: 1, duration: 0.45, ease: 'back.out(2)' }, '<0.15');
        });

        return tl.to({}, { duration: 2.4 })
            .to([...segments, ...fills, ...checks], { opacity: 0, duration: 0.4 })
            .set([...segments, ...fills, ...checks], { opacity: 1 });
    });
}

function animateEngineering(svg, isAlive, add) {
    const main = svg.querySelector('.eng-main');
    const branch = svg.querySelector('.eng-branch');
    const commits = svg.querySelectorAll('.eng-commit');
    const checks = svg.querySelectorAll('.eng-check');
    const marks = svg.querySelectorAll('.eng-check-mark');
    const ring = svg.querySelector('.eng-merge-ring');
    const pop = { scale: 0, transformOrigin: 'center' };

    loop(isAlive, add, () => gsap.timeline()
        .set([main, branch], { strokeDasharray: '1 2', strokeDashoffset: 1.02, opacity: 1 })
        .set(commits, { ...pop, opacity: 1 })
        .set(checks, { opacity: 0 })
        .set(marks, { strokeDasharray: '1 2', strokeDashoffset: 1.02 })
        .to(main, { strokeDashoffset: 0.75, duration: 0.6, ease: 'none' })
        .to(commits[0], { scale: 1, duration: 0.35, ease: 'back.out(3)' }, 0.1)
        .to(commits[1], { scale: 1, duration: 0.35, ease: 'back.out(3)' }, 0.4)
        .to(branch, { strokeDashoffset: 0.62, duration: 0.7, ease: 'power1.inOut' })
        .to(commits[2], { scale: 1, duration: 0.35, ease: 'back.out(3)' }, '-=0.15')
        .to(checks[0], { opacity: 1, duration: 0.2 }, '+=0.15')
        .to(marks[0], { strokeDashoffset: 0, duration: 0.3 }, '<')
        .to(branch, { strokeDashoffset: 0.42, duration: 0.45, ease: 'none' })
        .to(commits[3], { scale: 1, duration: 0.35, ease: 'back.out(3)' }, '-=0.1')
        .to(checks[1], { opacity: 1, duration: 0.2 }, '+=0.15')
        .to(marks[1], { strokeDashoffset: 0, duration: 0.3 }, '<')
        .to(branch, { strokeDashoffset: 0, duration: 0.7, ease: 'power1.inOut' }, '+=0.2')
        .to(main, { strokeDashoffset: 0, duration: 0.9, ease: 'none' }, '<')
        .to(commits[4], { scale: 1, duration: 0.4, ease: 'back.out(3)' }, '>-0.3')
        .fromTo(ring, { opacity: 0.8, scale: 1, transformOrigin: 'center' }, { opacity: 0, scale: 2.4, duration: 0.8, ease: 'power2.out' }, '<0.1')
        .to(svg.querySelectorAll('.eng-commit, .eng-check, .eng-main, .eng-branch'), { opacity: 0, duration: 0.5 }, '+=2.2'));
}

function animateFrontend(svg, isAlive, add) {
    const blocks = [...svg.querySelectorAll('.fe-block')];
    const toAttrs = (el, layout) => {
        const values = el.dataset[layout].split(',').map(Number);

        return el.tagName === 'circle'
            ? { cx: values[0], cy: values[1] }
            : { x: values[0], y: values[1], width: values[2], height: values[3] };
    };
    const morph = (layout) => {
        const tl = gsap.timeline();
        blocks.forEach((el, i) => tl.to(el, { attr: toAttrs(el, layout), duration: 1.1, ease: 'power3.inOut' }, i * 0.035));

        return tl;
    };

    loop(isAlive, add, () => gsap.timeline()
        .add(morph('m'), 1.8)
        .add(morph('d'), '+=2'));
}
