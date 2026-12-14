import Lenis from 'lenis';
import gsap from 'gsap';
import ScrollTrigger from 'gsap/ScrollTrigger';
import ScrollToPlugin from 'gsap/ScrollToPlugin';

// Expose to window for global access (Livewire components, Alpine.js)
// Done before other imports to ensure availability
window.gsap = gsap;
window.ScrollTrigger = ScrollTrigger;
window.ScrollToPlugin = ScrollToPlugin;
window.Lenis = Lenis;

import { isSafari, motionTier, onMotionTier, sampleFrame } from '@/performance.js';
import { emitParticles, particleUp, heroInView, particleTotal } from '@/particles.js';
import { isTracing, startFrameTrace, traceFrame, traceMark } from '@/frame-trace.js';
import { initExpertiseAnimations } from '@/expertise-animations.js';
import '@/guestbook-map.js';
import '@/expertise-explorer.js';
import { initSectionScroll } from '@/section-scroll.js';
import { initShipIt } from '@/ship-it.js';

initSectionScroll();

const reduceMotionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');

// Lenis only earns its keep on wheel and trackpad scrolling. With syncTouch
// off it passed touch scrolls straight through, so phones get native scroll
// with no Lenis in the loop, and its scrollTo cannot fight a content swap.
// Desktop Safari stutters under Lenis where Chrome and Firefox stay smooth,
// so it gets native scrolling too. Every window.lenis caller already falls
// back when it is missing.
const hasFinePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
const lenis = hasFinePointer && !isSafari && !reduceMotionQuery.matches
    ? new Lenis({
        // Lenis 1.3 damps with delta time (lerp * 60 as the decay), so this
        // already matches a 60Hz feel at 120Hz. Do not also scale it per frame.
        lerp: 0.1,
        smoothWheel: true,
        syncTouch: false,
        autoRaf: false,
    })
    : null;
window.lenis = lenis;

// Smooth wheel scrolling runs on the main thread, so it stutters with every
// missed frame. Native wheel scrolling runs on the compositor and stays smooth
// on a device that cannot hold the frame rate. Lite hands it back.
onMotionTier((tier) => {
  if (lenis) {
    lenis.options.smoothWheel = tier === 'full';
  }
});
window.initExpertiseAnimations = initExpertiseAnimations;

const trace = false;
let particlesOn = true;

// On-device debug switches, comma-separated: ?debug=trace,mutate
// trace: the frame overlay, see frame-trace.js.
// mutate: see startMutationProbe().
const debugFlags = new Set((new URLSearchParams(window.location.search).get('debug') ?? '').split(','));

if (debugFlags.has('trace')) {
  startFrameTrace(() => ({
    particles: particleTotal(),
    tier: motionTier(),
    lenis: Boolean(lenis),
  }));
}

gsap.registerPlugin(ScrollTrigger, ScrollToPlugin);

// Disable lag smoothing in GSAP to prevent lag/stutter in scroll animations with Lenis
gsap.ticker.lagSmoothing(0);

// iOS Safari resizes when the URL bar shows or hides. That does not change
// layout width, but ScrollTrigger.refresh() rebuilds the pinned elephant
// timeline mid-gesture. ProMotion animates the toolbar, so it fires more.
// Real rotations and desktop resizes still refresh.
ScrollTrigger.config({ ignoreMobileResize: true });

// Native scrolls Lenis does not drive (scrollbar drags, keys, and every wheel
// in lite) emit once per scroll event, which on ProMotion can be several
// times a frame and out of phase with paint. Coalesce those to the ticker,
// before the particle work, so the pin and the mask update once per frame.
let nativeScrollDirty = false;
lenis?.on('scroll', () => {
  if (lenis.isScrolling === 'native') {
    nativeScrollDirty = true;
    return;
  }
  ScrollTrigger.update();
});

gsap.ticker.add((time, deltaTime) => {
  const loopStart = isTracing() ? performance.now() : 0;
  let particleMs = 0;
  sampleFrame(time * 1000, deltaTime);

  if (nativeScrollDirty) {
    nativeScrollDirty = false;
    ScrollTrigger.update();
  }

  lenis?.raf(time * 1000);

  if (particlesOn) {
    const particleStart = loopStart ? performance.now() : 0;
    particleUp(deltaTime, trace);
    particleMs = loopStart ? performance.now() - particleStart : 0;
  }

  if (loopStart) {
    traceFrame(performance.now() - loopStart, particleMs);
  }
});

window.addEventListener('load', () => {
    requestAnimationFrame(() => {
        ScrollTrigger.refresh();
    });
});

// ScrollTrigger measures only on refresh, but content can change height after
// load: on a phone, opening an expertise area swaps the list for a panel of a
// different height. Left stale, the SHIP IT pin starts late and, fixed in
// place, covers the footer. Refresh when the page's height changes on its own;
// the height a refresh settles on (pin spacing included) doesn't count.
let settledHeight = 0;
let heightTimer;
ScrollTrigger.addEventListener('refresh', () => {
    settledHeight = document.documentElement.scrollHeight;
});
new ResizeObserver(() => {
    clearTimeout(heightTimer);
    heightTimer = setTimeout(() => {
        if (document.documentElement.scrollHeight === settledHeight) return;
        ScrollTrigger.refresh();
    }, 150);
}).observe(document.body);

function typingComplete() {
  particlesOn = true;
  emitParticles();
}

/**
 * Types a line into a .typing-animation element.
 *
 * On iPhone the hero stalled for ~140ms about every second while a line typed,
 * and stopped the moment typing did. Repainting inside the blurred terminal is
 * not the cost: at rest the caret's gradient repaints there every frame, and
 * the particles redraw behind it, with no stall. What only typing did was
 * change the page from script every 80ms (the text, then a clip-path, then a
 * glyph's visibility and the caret's position), and each fix made those
 * changes cheaper without removing them. Now a line makes no page changes
 * while it types. The whole line is set once, inside a clipping window, and
 * revealed by Web Animations alone: the window slides right as the text
 * inside it slides left by the same amount, so the text holds still while its
 * visible edge advances one character per step. The caret rides the same
 * steps. Once typed, the line goes back to plain text. ?debug=mutate checks
 * the theory on a device (see startMutationProbe()).
 */
function typeText(el, onComplete = null, initialDelay = 0.75, textOverride = null, charDelay = 0.08) {
  el._typingRun?.cancel();
  el._typingRun = null;
  el.querySelector('.typing-caret')?.remove();

  el.classList.add('visible');

  const text = (textOverride || el.getAttribute('data-typing-text') || el.textContent || '').trim();

  // Only set data-typing-text if we're not using an override (to preserve original text for sections)
  if (!el.hasAttribute('data-typing-text') && !textOverride) {
    el.setAttribute('data-typing-text', text);
  }

  let line = el.querySelector('.typing-text');
  if (!line) {
    line = document.createElement('span');
    line.className = 'typing-text';
    el.replaceChildren(line);
  }

  // Screen readers get the whole line at once; the reveal is for the eye.
  const spoken = document.createElement('span');
  spoken.className = 'sr-only';
  spoken.textContent = text;

  const typingWindow = document.createElement('span');
  typingWindow.className = 'typing-window';
  typingWindow.setAttribute('aria-hidden', 'true');
  const glyphs = document.createElement('span');
  glyphs.className = 'typing-glyphs';
  glyphs.textContent = text;
  typingWindow.append(glyphs);

  const caret = document.createElement('span');
  caret.className = 'typing-caret';
  caret.setAttribute('aria-hidden', 'true');

  // One DOM write for the line, then one layout read. The brand face is
  // monospace, but the bold is synthesized from the regular file, so measure
  // the real advance rather than trusting 1ch. The caret's 0.22em gap matches
  // where the resting caret (right: -0.3em) sits once the line is complete.
  const measureStart = performance.now();
  el.classList.add('is-typing');
  line.replaceChildren(spoken, typingWindow);
  el.appendChild(caret);

  const charCount = [...text].length;
  const lineWidth = glyphs.offsetWidth;
  const charWidth = charCount ? lineWidth / charCount : 0;
  const caretStart = line.offsetLeft + parseFloat(getComputedStyle(el).fontSize) * 0.22;
  traceMark(`type ${charCount} chars`, performance.now() - measureStart);

  const slide = (from, to) => [
    { transform: `translate3d(${from}px, 0, 0)` },
    { transform: `translate3d(${to}px, 0, 0)` },
  ];

  // Resting state before the delay runs out: the window sits wholly left of
  // the text, so none of it shows, and the caret waits at the start.
  typingWindow.style.transform = `translate3d(${-lineWidth}px, 0, 0)`;
  glyphs.style.transform = `translate3d(${lineWidth}px, 0, 0)`;
  caret.style.transform = `translate3d(${caretStart}px, 0, 0)`;

  // jump-start shows the first character the moment the delay ends, and the
  // last one charDelay before the animation finishes, as the old per-glyph
  // timeline did.
  const timing = {
    duration: Math.max(charCount, 1) * charDelay * 1000,
    delay: initialDelay * 1000,
    easing: `steps(${Math.max(charCount, 1)}, jump-start)`,
    fill: 'forwards',
  };
  const animations = [
    typingWindow.animate(slide(-lineWidth, 0), timing),
    glyphs.animate(slide(lineWidth, 0), timing),
    caret.animate(slide(caretStart, caretStart + charCount * charWidth), timing),
  ];

  let completeCall = null;
  const run = {
    cancel() {
      animations.forEach((animation) => animation.cancel());
      completeCall?.kill();
    },
  };
  el._typingRun = run;

  Promise.all(animations.map((animation) => animation.finished))
    .then(() => {
      if (el._typingRun !== run) return;

      // Back to plain text, and the blinking resting caret takes over.
      line.textContent = text;
      caret.remove();
      el.classList.remove('is-typing');

      if (onComplete) {
        completeCall = gsap.delayedCall(0.07, onComplete);
      }
    })
    .catch(() => {
      // Cancelled by a newer line.
    });

  return run;
}

const heroText = document.querySelector('#hero-typing');
const terminal = document.querySelector('.terminal-window');
const terminalWrapper = document.querySelector('.terminal-parallax-wrapper');
const heroStrings = [
  "Hey, glad you're here.",
  "I build things people rely on.",
  "I'm a proud dad!",
  "I love hiking and all dogs.",
  "Thanks for stopping by!",
];
let heroIndex = 0;
let heroTypingTimer = null;
// One pass through the lines, then home to the greeting the page loads with,
// and rest there. A line that types forever never lets the hero settle.
let heroPassDone = false;

function cycleHeroText(firstDelay = null) {
  if (!heroText) return;
  
  if (heroTypingTimer) {
    heroTypingTimer.kill();
    heroTypingTimer = null;
  }
  
  if (!heroInView() && heroIndex !== 0) {
    // If not visible and not the first text, just wait
    heroTypingTimer = gsap.delayedCall(1, () => cycleHeroText());
    return;
  }

  const delay = firstDelay !== null ? firstDelay : (heroIndex === 0 ? 0.75 : 0.5);
  
  typeText(heroText, () => {
    if (heroIndex === 0 && heroPassDone) {
      return;
    }

    if (heroIndex === 0) {
      typingComplete();
    }

    // Wait for a bit before clearing and typing next
    heroTypingTimer = gsap.delayedCall(2.5, () => {
        heroIndex = (heroIndex + 1) % heroStrings.length;
        heroPassDone = heroPassDone || heroIndex === 0;
        cycleHeroText();
    });
  }, delay, heroStrings[heroIndex]);
}

/**
 * ?debug=mutate: the hero rests on its first line, and a hidden element's
 * text changes every 80ms, as the old typewriter changed the page, with
 * nothing on screen moving. If the ~1s iPhone stalls come back with this on,
 * page changes alone set them off, not rendering.
 */
function startMutationProbe() {
  const probe = document.createElement('span');
  probe.className = 'sr-only';
  probe.setAttribute('aria-hidden', 'true');
  document.body.appendChild(probe);

  const text = heroStrings.join(' ');
  let count = 0;
  setInterval(() => {
    count = (count % text.length) + 1;
    probe.textContent = text.slice(0, count);
    traceMark(`mutate ${count}`);
  }, 80);
}

function startHeroIntro() {
  // The name and the opening line are already in the HTML and visible.
  // Wait two frames so that paint can record them, then let the typewriter
  // take over. Reduced motion leaves the finished line alone.
  const begin = () => {
    particlesOn = true;

    if (reduceMotionQuery.matches) {
      heroText.classList.add('visible');
      return;
    }

    if (debugFlags.has('mutate')) {
      heroText.classList.add('visible');
      startMutationProbe();
      return;
    }

    cycleHeroText(0.2);
  };

  requestAnimationFrame(() => requestAnimationFrame(begin));
}

if (heroText) {
  startHeroIntro();
}

// Header .dev color is a CSS animation. A GSAP color tween on the sticky
// header repainted the backdrop-blur layer on every ticker frame.

// Hero gradient rides a CSS animation (see app.css). Driving background-position
// from the GSAP ticker repainted background-clip text on every ProMotion frame
// and shared that ticker with Lenis and the particles.

// Hero terminal parallax. Where the browser can run it as a scroll-driven
// animation (Safari, Chrome), app.css does: it moves in step with the scroll
// on the compositor. Driven from here, iOS Safari's native scroll ran ahead of
// the main thread and the terminal caught up in visible steps. Firefox has no
// scroll timelines yet, so it keeps this one. Reduced motion skips it in both.
if (terminalWrapper && !reduceMotionQuery.matches && !CSS.supports('animation-timeline: scroll()')) {
  gsap.to(terminalWrapper, {
    y: -120,
    ease: "none",
    scrollTrigger: {
      trigger: "#hero",
      start: "top top",
      end: "bottom top",
      scrub: true
    }
  });
}

// Section headings keep the prompt and caret as a static motif. Only the
// hero line types. main loop is handled by gsap.ticker above.

// Initialize Expertise animations
initExpertiseAnimations();
initShipIt();
