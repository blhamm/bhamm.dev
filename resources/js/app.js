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

import { emitParticles, particleUp, emitFromElement } from '@/particles.js';
import { initExpertiseAnimations } from '@/expertise-animations.js';
import { initDotMatrix } from '@/dot-matrix.js';
import '@/guestbook-map.js';

const reduceMotionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');
const lenis = new Lenis({
    // Lenis 1.3 damps with delta time (lerp * 60 as the decay), so this 0.1
    // already matches a 60Hz feel at 120Hz. Do not also scale it per frame.
    lerp: 0.1,
    smoothWheel: !reduceMotionQuery.matches,
    syncTouch: false,
    autoRaf: false,
});
window.lenis = lenis;
window.initExpertiseAnimations = initExpertiseAnimations;

const trace = false;
let particlesOn = true;

gsap.registerPlugin(ScrollTrigger, ScrollToPlugin, Draggable, MotionPathPlugin);

// Disable lag smoothing in GSAP to prevent lag/stutter in scroll animations with Lenis
gsap.ticker.lagSmoothing(0);

// iOS Safari resizes when the URL bar shows or hides. That does not change
// layout width, but ScrollTrigger.refresh() rebuilds the pinned elephant
// timeline mid-gesture. ProMotion animates the toolbar, so it fires more.
// Real rotations and desktop resizes still refresh.
ScrollTrigger.config({ ignoreMobileResize: true });

// Native touch scroll (syncTouch: false) emits once per scroll event, which
// on ProMotion can be several times a frame and out of phase with paint.
// Coalesce those to the ticker, before the particle work, so the pin and the
// mask update once per frame. Wheel scrolling is already inside lenis.raf.
let nativeScrollDirty = false;
lenis.on('scroll', () => {
  if (lenis.isScrolling === 'native') {
    nativeScrollDirty = true;
    return;
  }
  ScrollTrigger.update();
});

gsap.ticker.add((time, deltaTime) => {
  if (nativeScrollDirty) {
    nativeScrollDirty = false;
    ScrollTrigger.update();
  }

  lenis.raf(time * 1000);

  if (particlesOn) {
    particleUp(deltaTime, trace);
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

function typeText(el, onComplete = null, initialDelay = 0.75, textOverride = null) {
  if (el._typingTimeline) {
    el._typingTimeline.kill();
    el._typingTimeline = null;
  }

  el.classList.add('visible');

  const rawText = textOverride || el.getAttribute('data-typing-text') || el.innerText;
  const text = rawText ? rawText.trim() : '';
  
  // Only set data-typing-text if we're not using an override (to preserve original text for sections)
  if (!el.hasAttribute('data-typing-text') && !textOverride) {
    el.setAttribute('data-typing-text', text);
  }

  const chars = text.split('');
  el.innerText = '\u00a0';

  const tl = gsap.timeline({ delay: initialDelay });
  el._typingTimeline = tl;

  chars.forEach((char, i) => {
    tl.call(() => {
      if (i === 0) el.innerText = '';
      el.innerText += char === ' ' ? '\u00a0' : char;
    }, null, i * 0.08);
  });

  if (onComplete) {
    tl.call(onComplete, null, '+=0.15');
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
let isHeroVisible = true;
let heroTypingTimer = null;

function cycleHeroText(firstDelay = null) {
  if (!heroText) return;
  
  if (heroTypingTimer) {
    heroTypingTimer.kill();
    heroTypingTimer = null;
  }
  
  if (!isHeroVisible && heroIndex !== 0) {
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
  const heroSection = document.querySelector('#hero');
  if (heroSection) {
      const observer = new IntersectionObserver((entries) => {
          isHeroVisible = entries[0].isIntersecting;
      }, { threshold: 0 });
      observer.observe(heroSection);
  }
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

// Section headings typing
const sectionHeadings = document.querySelectorAll('.typing-animation:not(#hero-typing)');
sectionHeadings.forEach((el) => {
  ScrollTrigger.create({
    trigger: el,
    start: 'top 85%',
    onEnter: () => typeText(el, null, 0.2), // shorter delay for sections
    onEnterBack: () => typeText(el, null, 0.2),
  });
});

// main loop is now handled by gsap.ticker above

// Initialize Expertise animations
initExpertiseAnimations();
