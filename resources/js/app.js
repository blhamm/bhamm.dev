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

// On-device frame overlay, see frame-trace.js: ?debug=trace
if (new URLSearchParams(window.location.search).get('debug') === 'trace') {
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
 * Every keystroke used to change the whole line: first its text, then a
 * clip-path over it, with the caret walking on CSS variables. Inside the
 * blurred terminal that made WebKit restyle and repaint the line on every
 * step, and on iPhone it added up to a ~140ms stall about every second while
 * a line typed, gone the moment typing stopped. Now each keystroke shows one
 * glyph (a repaint the size of a character) and moves a caret that is its own
 * compositor layer (a transform, no repaint at all). Nothing on the heading
 * itself changes until the line is done, when it goes back to plain text.
 */
function typeText(el, onComplete = null, initialDelay = 0.75, textOverride = null, charDelay = 0.08) {
  el._typingTimeline?.kill();
  el._typingTimeline = null;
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

  // Screen readers get the whole line at once; the glyphs are for the eye.
  const spoken = document.createElement('span');
  spoken.className = 'sr-only';
  spoken.textContent = text;

  const glyphs = document.createElement('span');
  glyphs.setAttribute('aria-hidden', 'true');
  const chars = [...text].map((char) => {
    const glyph = document.createElement('span');
    glyph.textContent = char;
    glyph.style.visibility = 'hidden';
    return glyph;
  });
  glyphs.append(...chars);

  const caret = document.createElement('span');
  caret.className = 'typing-caret';
  caret.setAttribute('aria-hidden', 'true');

  // One DOM write for the line, then one layout read. The brand face is
  // monospace, but the bold is synthesized from the regular file, so measure
  // the real advance rather than trusting 1ch. The caret's 0.22em gap matches
  // where the resting caret (right: -0.3em) sits once the line is complete.
  el.classList.add('is-typing');
  line.replaceChildren(spoken, glyphs);
  el.appendChild(caret);

  const charWidth = chars.length ? glyphs.offsetWidth / chars.length : 0;
  const caretStart = line.offsetLeft + parseFloat(getComputedStyle(el).fontSize) * 0.22;
  const moveCaret = (count) => {
    caret.style.transform = `translate3d(${caretStart + count * charWidth}px, 0, 0)`;
  };
  moveCaret(0);

  const reveal = (count) => {
    const start = performance.now();
    chars[count - 1].style.visibility = '';
    moveCaret(count);
    traceMark(`type ${count}/${chars.length}`, performance.now() - start);
  };

  const tl = gsap.timeline({ delay: initialDelay });
  el._typingTimeline = tl;

  for (let i = 1; i <= chars.length; i++) {
    tl.call(() => reveal(i), null, (i - 1) * charDelay);
  }

  // Back to plain text, and the blinking resting caret takes over.
  tl.call(() => {
    line.textContent = text;
    caret.remove();
    el.classList.remove('is-typing');
  }, null, `+=${charDelay}`);

  if (onComplete) {
    tl.call(onComplete, null, '+=0.07');
  }

  return tl;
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
