import Lenis from 'lenis';
import gsap from 'gsap';
import ScrollTrigger from 'gsap/ScrollTrigger';
import ScrollToPlugin from 'gsap/ScrollToPlugin';
import Draggable from 'gsap/Draggable';
import MotionPathPlugin from 'gsap/MotionPathPlugin';

// Expose to window for global access (Livewire components, Alpine.js)
// Done before other imports to ensure availability
window.gsap = gsap;
window.ScrollTrigger = ScrollTrigger;
window.ScrollToPlugin = ScrollToPlugin;
window.Draggable = Draggable;
window.MotionPathPlugin = MotionPathPlugin;
window.Lenis = Lenis;

import { isSafari, motionTier, onMotionTier, sampleFrame } from '@/performance.js';
import { emitParticles, particleUp, emitFromElement, heroInView, particleTotal } from '@/particles.js';
import { isTracing, startFrameTrace, traceFrame, traceMark } from '@/frame-trace.js';
import { initExpertiseAnimations } from '@/expertise-animations.js';
import { initDotMatrix } from '@/dot-matrix.js';
import '@/guestbook-map.js';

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

gsap.registerPlugin(ScrollTrigger, ScrollToPlugin, Draggable, MotionPathPlugin);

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
        initDotMatrix();
    });
});

const avatar = document.getElementById('avatar');
const gradient = document.querySelector('.gradient');
const container = document.querySelector('.avatar-container');

let avatarShown = false;
function typingComplete() {
  particlesOn = true;
  
  // Emit from the avatar position
  if (container) {
    emitFromElement(container);
  } else {
    emitParticles();
  }

  if (!avatarShown) {
    showScrollHelperText();
    showAvatar();
    avatarShown = true;
  }
}

function showScrollHelperText() {
  const heroIdentity = document.querySelector('.hero-identity');
  if (heroIdentity) {
    gsap.fromTo(heroIdentity, { autoAlpha: 0, y: -12 }, { autoAlpha: 1, y: 0, duration: 0.6, delay: 0.15, ease: 'power2.out' });
  }

  const scrollHelperText = document.querySelector('.scroll-helper-text');
  if (scrollHelperText) {
    gsap.fromTo(scrollHelperText, { autoAlpha: 0, y: -20 }, { autoAlpha: 1, y: 0, ease: 'circ' });
    scrollHelperText.classList.add('animate-pulse');
  }
}

function showAvatar() {
  if (container && gradient && avatar) {
    // drive primarily by container scale with moderate overshoot
    gsap.to(container, {
      scale: 1,
      autoAlpha: 1,
      duration: 0.7,
      ease: "back.out(1.2)"
    });

    // Fade in children with a slight stagger to ensure they feel connected but layered
    gsap.to([gradient, avatar], {
      autoAlpha: 1,
      duration: 0.5,
      stagger: 0.1,
      ease: "power2.out",
      onComplete: () => {
        gradient.classList.add('slow-spin');
      }
    });
  }
}

/**
 * Types text into a .typing-animation element. The whole line goes into its
 * .typing-text span once and a clip-path on that span reveals it one
 * monospace character at a time, while the caret rides a transform. Rewriting the text per character made Safari
 * lay out and repaint the gradient-clipped hero text inside the blurred
 * terminal 12 times a second, which stalled the whole page (particles
 * included) for ~130ms about every second while a line typed.
 */
function typeText(el, onComplete = null, initialDelay = 0.75, textOverride = null, charDelay = 0.08) {
  if (el._typingTimeline) {
    el._typingTimeline.kill();
    el._typingTimeline = null;
  }

  el.classList.add('visible');

  const rawText = textOverride || el.getAttribute('data-typing-text') || el.textContent;
  const text = rawText ? rawText.trim() : '';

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

  // Same task as the first reveal(0), so the full line never paints unclipped.
  el.classList.add('is-typing');
  if (line.textContent !== text) {
    line.textContent = text;
  }

  // One layout read per line. The brand face is monospace, but the bold is
  // synthesized from the regular file, so measure the real advance rather
  // than trusting 1ch.
  const lineWidth = line.offsetWidth;
  const charWidth = text.length ? lineWidth / text.length : 0;
  el.style.setProperty('--char-width', `${charWidth}px`);
  el.style.setProperty('--line-start', `${line.offsetLeft}px`);

  // The clip goes straight on the span. Safari does not always repaint a
  // child's clip-path when an inherited custom property changes, so a
  // var() driven clip fell behind the caret there.
  const reveal = (count) => {
    const start = performance.now();
    el.style.setProperty('--typed', String(count));
    line.style.clipPath = `inset(-0.5em ${lineWidth - count * charWidth}px -0.5em -0.5em)`;
    traceMark(`type ${count}/${text.length}`, performance.now() - start);
  };
  reveal(0);

  const tl = gsap.timeline({ delay: initialDelay });
  el._typingTimeline = tl;

  for (let i = 1; i <= text.length; i++) {
    tl.call(() => reveal(i), null, (i - 1) * charDelay);
  }

  // Drop the clip once typed, so a glyph wider than its cell is never cut off.
  tl.call(() => {
    el.classList.remove('is-typing');
    line.style.clipPath = '';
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
  "Hey, I'm Brandon.",
  "I write, test and ship code.",
  "I'm a proud dad!",
  "I love hiking and all dogs.",
  "Thanks for stopping by!",
];
let heroIndex = 0;
let heroTypingTimer = null;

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
    if (heroIndex === 0) {
      typingComplete();
    }
    
    // Wait for a bit before clearing and typing next
    heroTypingTimer = gsap.delayedCall(2.5, () => {
        heroIndex = (heroIndex + 1) % heroStrings.length;
        cycleHeroText();
    });
  }, delay, heroStrings[heroIndex]);
}

function startHeroIntro() {
  if (!terminal) {
    gsap.set(heroText, { autoAlpha: 1 });
    cycleHeroText();
    return;
  }

  const tl = gsap.timeline({
    delay: 0.5,
    onStart: () => {
      particlesOn = true;
    }
  });

  tl.fromTo(terminal, {
    autoAlpha: 0,
    y: 120,
  }, {
    autoAlpha: 1,
    y: 0,
    duration: 1.4,
    ease: "back.out(1.7)"
  });

  tl.addLabel("settled", "+=0.2");

  tl.add(() => {
    if (!avatarShown) {
      showAvatar();
      showScrollHelperText();
      avatarShown = true;
    }
  }, "settled");

  tl.add(() => {
    gsap.to(heroText, { autoAlpha: 1, duration: 0.4 });
    cycleHeroText(0.2); // Snappier first type after intro
  }, "settled+=0.1");
}

if (heroText) {
  startHeroIntro();
}

// Header .dev color is a CSS animation. A GSAP color tween on the sticky
// header repainted the backdrop-blur layer on every ticker frame.

// Hero gradient rides a CSS animation (see app.css). Driving background-position
// from the GSAP ticker repainted background-clip text on every ProMotion frame
// and shared that ticker with Lenis and the particles.

// Hero Terminal Parallax
if (terminalWrapper) {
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

/**
 * Seconds per character for section headings. The hero keeps typeText's
 * slower default; headings are read while scrolling, so they type faster.
 */
const SECTION_CHAR_DELAY = 0.045;

/**
 * Types a section heading. A .typing-continuation sibling is a second line of
 * the same heading: it waits clipped, without a caret, then takes the caret
 * over once the first line is typed.
 */
function typeHeading(el) {
  const continuation = el.nextElementSibling?.classList.contains('typing-continuation')
    ? el.nextElementSibling
    : null;

  if (!continuation) {
    typeText(el, null, 0.2, null, SECTION_CHAR_DELAY);

    return;
  }

  const secondLine = typeText(continuation, null, 0.1, null, SECTION_CHAR_DELAY);
  secondLine.pause();
  continuation.classList.add('caret-off');
  el.classList.remove('caret-off');

  typeText(el, () => {
    el.classList.add('caret-off');
    continuation.classList.remove('caret-off');
    secondLine.restart(true);
  }, 0.2, null, SECTION_CHAR_DELAY);
}

// Section headings typing
const sectionHeadings = document.querySelectorAll('.typing-animation:not(#hero-typing):not(.typing-continuation)');
sectionHeadings.forEach((el) => {
  ScrollTrigger.create({
    trigger: el,
    start: 'top 85%',
    onEnter: () => typeHeading(el), // shorter delay for sections
    onEnterBack: () => typeHeading(el),
  });
});

// main loop is now handled by gsap.ticker above

// Initialize Expertise animations
initExpertiseAnimations();
