// Nav targets land with their top edge on the header's bottom border, so the
// two draw one line, and scroll-spy changes at that same line. A section's
// edge is the rule above it, or its own top when it starts on one
// (Expertise). About has no rule: its edge is where the content starts under
// the header, so it lands as the page was laid out.

export const SECTION_IDS = ['hero', 'about', 'expertise', 'guestbook', 'kit'];

// A rule counts as a section's edge only if it sits within this distance above
// the section: the gap between sections is 6rem, with the rule halfway.
const RULE_REACH = 64;

// Layout position, ignoring transforms: About scales in on scroll, and its
// box would otherwise move with the animation.
const pageTop = (element) => {
  let top = 0;
  for (let node = element; node; node = node.offsetParent) top += node.offsetTop;
  return top;
};

const header = () => document.querySelector('header');

// The header's bottom border, measured from the viewport top while it is stuck.
export const headerLine = () => {
  const el = header();
  return el ? el.offsetHeight - 1 : 0;
};

/**
 * The page y of a section's top edge line, or null when it is not on the page.
 */
export const sectionEdge = (id) => {
  const section = document.getElementById(id);
  if (!section) return null;
  if (id === 'hero') return 0;

  // The header is sticky, so its own offset follows the scroll. The content
  // after it starts where its bottom border sits before it sticks.
  if (id === 'about') {
    const content = header()?.nextElementSibling;
    return content ? pageTop(content) - 1 : pageTop(section);
  }

  const top = pageTop(section);
  const rules = document.querySelectorAll('[data-section-rule]');
  let edge = top;
  for (const rule of rules) {
    const y = pageTop(rule);
    if (y <= top + 1 && top - y <= RULE_REACH && y < edge + 1) edge = y;
  }

  return edge;
};

/**
 * The scroll position that puts a section's edge on the header's bottom border.
 */
export const sectionScrollTop = (id) => {
  const edge = sectionEdge(id);
  if (edge === null) return null;
  return id === 'hero' ? 0 : Math.max(0, Math.round(edge - headerLine()));
};

// Scroll-spy reads edges on every scroll, so they are measured once and
// measured again only when the page's size changes.
let cachedEdges = null;
let cachedLine = 0;
if (typeof ResizeObserver !== 'undefined') {
  new ResizeObserver(() => { cachedEdges = null; }).observe(document.documentElement);
}
window.addEventListener('resize', () => { cachedEdges = null; }, { passive: true });

/**
 * The nav item for the current scroll position: the last section whose edge
 * has reached the header's bottom border.
 */
export const currentSection = () => {
  if (!cachedEdges) {
    cachedEdges = SECTION_IDS.map((id) => [id, sectionEdge(id)]);
    cachedLine = headerLine();
  }
  const line = window.scrollY + cachedLine + 0.5;
  let current = SECTION_IDS[0];
  for (const [id, edge] of cachedEdges) {
    if (edge !== null && edge <= line) current = id;
  }
  return current;
};

export const scrollToSection = (id, { immediate = false } = {}) => {
  const top = sectionScrollTop(id);
  if (top === null) return false;
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const instant = immediate || reduceMotion;

  if (window.lenis) {
    window.lenis.scrollTo(top, { immediate: instant, force: true, lock: !instant });
  } else {
    window.scrollTo({ top, behavior: instant ? 'instant' : 'smooth' });
  }

  return true;
};

export const initSectionScroll = () => {
  document.addEventListener('click', (event) => {
    if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
    const link = event.target.closest?.('a[href^="#"]');
    if (!link) return;
    const id = link.getAttribute('href').slice(1);
    if (!SECTION_IDS.includes(id)) return;
    if (!scrollToSection(id)) return;
    event.preventDefault();
    if (window.location.hash !== `#${id}`) history.pushState(null, '', `#${id}`);
  });

  // The browser's own jump to a URL fragment can run after ours. Each
  // section's scroll margin is its edge offset, so that jump lands it the
  // same way. The header line is the CSS scroll-padding-top.
  const setMargins = () => {
    for (const id of SECTION_IDS.slice(1)) {
      const section = document.getElementById(id);
      const edge = sectionEdge(id);
      if (section && edge !== null) section.style.scrollMarginTop = `${Math.max(0, pageTop(section) - edge)}px`;
    }
  };
  setMargins();
  if (typeof ResizeObserver !== 'undefined') {
    let queued = false;
    new ResizeObserver(() => {
      if (queued) return;
      queued = true;
      requestAnimationFrame(() => { queued = false; setMargins(); });
    }).observe(document.documentElement);
  }

  // A deep link lands after layout settles: images and fonts move the edges.
  const id = window.location.hash.slice(1);
  if (SECTION_IDS.includes(id)) {
    const land = () => scrollToSection(id, { immediate: true });
    requestAnimationFrame(land);
    document.fonts?.ready.then(land);
    window.addEventListener('load', () => requestAnimationFrame(land), { once: true });
  }
};

window.sectionScroll = { sectionEdge, sectionScrollTop, currentSection, scrollToSection };
