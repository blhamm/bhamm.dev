import gsap from 'gsap';
import ScrollTrigger from 'gsap/ScrollTrigger';

/**
 * The sign-off, in two scenes.
 *
 * SHIP IT finale: one scrubbed, pinned timeline. cloud deploy types itself
 * out, each step spins then ticks green, LIVE, and a fresh prompt waits.
 *
 * Footer elephant: once the footer's top line is in view, the PHP elephant
 * gallops in from the right along it, skids to a stop in the middle, and
 * says ship it! in a speech bubble, which then hops three times.
 *
 * Both move only by transform and opacity, and text only changes when the
 * visible value does. The markup is each scene's finished frame, so reduced
 * motion keeps it as is.
 */

const SPINNER = ['⠋', '⠙', '⠹', '⠸', '⠼', '⠴', '⠦', '⠧', '⠇', '⠏'];

/**
 * The held screen height from the head script (see partials/head). innerHeight
 * follows the toolbar, so a refresh with the bar hidden made the pin longer.
 */
const stableViewportHeight = () => {
    const held = getComputedStyle(document.documentElement).getPropertyValue('--stable-svh').trim();
    return held.endsWith('px') ? parseFloat(held) : window.innerHeight;
};

const clamp01 = (value) => Math.min(1, Math.max(0, value));
const easeOutCubic = (t) => 1 - Math.pow(1 - t, 3);

function initDeploy(root) {
    const $ = (selector) => root.querySelector(selector);
    const $$ = (selector) => [...root.querySelectorAll(selector)];

    const enter = $('[data-ship-enter]');
    const command = $('[data-ship-command]');
    const caret = $('[data-ship-caret]');
    const live = $('[data-ship-live]');
    const next = $('[data-ship-next]');

    const commandText = command.dataset.text;
    const steps = $$('[data-ship-step]').map((step) => ({
        step,
        icon: step.querySelector('[data-ship-icon]'),
        meta: step.querySelector('[data-ship-meta]'),
        state: '',
    }));

    let typed = -1;
    const renderTyping = (progress) => {
        const count = Math.round(progress * commandText.length);
        if (count === typed) return;
        typed = count;
        command.textContent = commandText.slice(0, count);
    };

    const renderDeploy = (value) => {
        const frame = SPINNER[Math.floor(value * 24) % SPINNER.length];

        steps.forEach((part, index) => {
            const local = value - index;
            const state = local <= 0 ? 'waiting' : local < 0.72 ? 'running' : 'done';
            const key = state === 'running' ? `running:${frame}` : state;
            if (key === part.state) return;
            part.state = key;

            const isDone = state === 'done';
            part.step.style.opacity = state === 'waiting' ? '0' : '1';
            part.meta.style.opacity = isDone ? '1' : '0';
            part.icon.textContent = isDone ? '✓' : frame;
            part.icon.classList.toggle('text-ink-green', isDone);
            part.icon.classList.toggle('dark:text-pale-night-green', isDone);
            part.icon.classList.toggle('text-ink-teal', !isDone);
            part.icon.classList.toggle('dark:text-pale-night-teal', !isDone);
        });
    };

    gsap.set(caret, { display: 'inline-block' });
    gsap.set(live, { autoAlpha: 0, y: 8 });
    gsap.set(next, { autoAlpha: 0 });
    renderTyping(0);
    renderDeploy(0);

    // The window rises into place as the section arrives.
    gsap.fromTo(
        enter,
        { y: 60, autoAlpha: 0 },
        {
            y: 0,
            autoAlpha: 1,
            ease: 'power2.out',
            scrollTrigger: { trigger: root, start: 'top 85%', end: 'top 25%', scrub: 0.2 },
        },
    );

    const typing = { p: 0 };
    const deploy = { v: 0 };

    const tl = gsap.timeline({
        defaults: { ease: 'none' },
        scrollTrigger: {
            trigger: root,
            start: 'top top',
            end: () => `+=${Math.round(stableViewportHeight() * (window.innerWidth < 768 ? 1.3 : 1.5))}`,
            // A short catch-up instead of 1:1: hides Safari's whole-pixel steps.
            scrub: 0.2,
            pin: true,
            anticipatePin: 1,
            invalidateOnRefresh: true,
        },
    });

    tl.to(typing, { p: 1, duration: 1.2, onUpdate: () => renderTyping(typing.p) }, 0.2);
    tl.set(caret, { display: 'none' }, 1.5);
    tl.to(deploy, { v: steps.length, duration: 3, onUpdate: () => renderDeploy(deploy.v) }, 1.6);
    tl.to(live, { autoAlpha: 1, y: 0, duration: 0.3, ease: 'power2.out' }, 4.7);
    tl.set(next, { autoAlpha: 1 }, 5.05);
    // A beat of stillness before the pin lets go.
    tl.to({}, { duration: 0.5 }, 5.1);
}

function initFooterElephant(footer) {
    const elephant = footer.querySelector('[data-footer-elephant]');
    const body = footer.querySelector('[data-footer-elephant-body]');
    const bubble = footer.querySelector('[data-footer-elephant-bubble]');
    if (!elephant || !body) return;

    // From standing in the middle to just past the right edge of the screen.
    let enterX = 0;
    const measure = () => {
        enterX = window.innerWidth - (footer.getBoundingClientRect().left + elephant.offsetLeft) + 8;
    };

    // Gallops in, slowing as it comes, then skids: leans back, squashes, settles.
    const RUN = 0.8;
    const STRIDES = 6;
    const render = (p) => {
        const width = elephant.offsetWidth;
        let x = 0;
        let y = 0;
        let rotate = 0;
        let squash = 0;

        if (p < RUN) {
            const a = p / RUN;
            x = enterX * (1 - easeOutCubic(a));
            const stride = Math.abs(Math.sin(a * Math.PI * STRIDES));
            y = -stride * 0.12 * width * (1 - a * 0.7);
            squash = 0.08 * (1 - stride) * (1 - a * 0.5);
            rotate = -3 * Math.cos(a * Math.PI * STRIDES * 2) * (1 - a);
        } else {
            const s = clamp01((p - RUN) / (1 - RUN));
            const skid = Math.sin(s * Math.PI);
            rotate = 8 * skid;
            squash = 0.12 * skid;
        }

        elephant.style.transform = `translate3d(${x}px, ${y}px, 0)`;
        body.style.transform = `rotate(${rotate}deg) scale(${1 + squash * 0.5}, ${1 - squash})`;
    };

    const run = { p: 0 };
    measure();
    render(0);

    // Once it has stopped, it says its line: the bubble pops up from its head.
    const pop = bubble
        ? gsap.fromTo(
              bubble,
              { autoAlpha: 0, scale: 0.3, y: 6 },
              {
                  autoAlpha: 1,
                  scale: 1,
                  y: 0,
                  duration: 0.45,
                  ease: 'back.out(2.2)',
                  paused: true,
                  // Hand the transform to the CSS hop (see app.css) once it's up.
                  onComplete: () => {
                      gsap.set(bubble, { clearProps: 'transform' });
                      bubble.classList.add('footer-bubble-chatty');
                  },
              },
          )
        : null;

    // Played, not scrubbed: the footer is only a short scroll, too little
    // runway for a gallop. Once its top line is well in view the elephant
    // runs in; scrolled back above it, it resets offstage for next time.
    const tween = gsap.to(run, {
        p: 1,
        duration: 1.5,
        ease: 'none',
        paused: true,
        onUpdate: () => render(run.p),
        onComplete: () => pop?.play(),
    });

    ScrollTrigger.create({
        trigger: footer,
        // Half the footer's height above the screen's bottom: at the nav's
        // height, the footer's top never reaches 90% at the end of the page.
        start: 'top bottom-=32',
        invalidateOnRefresh: true,
        onRefresh: () => {
            measure();
            render(run.p);
        },
        onEnter: () => tween.play(),
        onLeaveBack: () => {
            tween.pause(0);
            bubble?.classList.remove('footer-bubble-chatty');
            pop?.pause(0);
        },
    });
}

export function initShipIt() {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    const root = document.querySelector('[data-ship-it]');
    if (root) initDeploy(root);

    const footer = document.querySelector('footer');
    if (footer) initFooterElephant(footer);

    ScrollTrigger.refresh();
}
