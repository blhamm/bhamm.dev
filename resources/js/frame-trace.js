/**
 * On-device frame trace, shown as an overlay with ?debug=trace when the
 * assets are built with VITE_FRAME_TRACE=true.
 *
 * Phones have no console without a cabled Web Inspector, so this prints the
 * numbers on the page. Each ticker frame records the gap since the previous
 * frame and how long our own loop work took. A long gap with little loop
 * work means the stall happened outside our frame callback (style, layout,
 * paint, compositing or GC). Recent marks (typing steps, line starts) are
 * kept so each long frame shows what had just happened before it.
 */

const LONG_FRAME_MS = 50;
const MAX_LONG_FRAMES = 8;

let overlay = null;
let windowFrames = [];
let windowStart = 0;
let longFrames = [];
let lastMark = null;
let previousTime = 0;
let getStats = () => ({});

export function startFrameTrace(statsProvider) {
    getStats = statsProvider;
    overlay = document.createElement('pre');
    overlay.setAttribute('aria-hidden', 'true');
    overlay.style.cssText = [
        'position:fixed', 'left:6px', 'top:64px', 'z-index:2147483647', 'margin:0',
        'padding:6px 8px', 'max-width:calc(100vw - 12px)', 'pointer-events:none',
        'font:10px/1.35 ui-monospace,monospace', 'color:#c3e88d',
        'background:rgba(0,0,0,0.78)', 'border-radius:6px', 'white-space:pre',
        'contain:strict', 'width:min(420px, calc(100vw - 12px))', 'height:230px', 'transform:translateZ(0)',
    ].join(';');
    document.body.appendChild(overlay);
}

export function isTracing() {
    return overlay !== null;
}

/** Notes something that just happened, such as a typing step. */
export function traceMark(label, durationMs = 0) {
    if (!overlay) {
        return;
    }

    lastMark = { label, at: performance.now(), durationMs };
}

/**
 * Records one ticker frame.
 *
 * @param {number} loopMs time spent in the whole ticker callback
 * @param {number} particleMs time spent in the particle step
 */
export function traceFrame(loopMs, particleMs) {
    if (!overlay) {
        return;
    }

    const now = performance.now();
    const gap = previousTime ? now - previousTime : 0;
    previousTime = now;

    if (!gap) {
        windowStart = now;

        return;
    }

    windowFrames.push({ gap, loopMs, particleMs });

    if (gap >= LONG_FRAME_MS) {
        const markAge = lastMark ? now - gap - lastMark.at : null;
        longFrames.unshift({
            at: now / 1000,
            gap,
            loopMs,
            mark: lastMark && markAge < 500
                ? `${lastMark.label} ${lastMark.durationMs.toFixed(1)}ms, ${Math.round(markAge)}ms before`
                : 'no recent mark',
        });
        longFrames.length = Math.min(longFrames.length, MAX_LONG_FRAMES);
    }

    if (now - windowStart >= 1000) {
        render(now - windowStart);
        windowFrames = [];
        windowStart = now;
    }
}

function render(spanMs) {
    const gaps = windowFrames.map((frame) => frame.gap).sort((a, b) => a - b);
    const loops = windowFrames.map((frame) => frame.loopMs);
    const particles = windowFrames.map((frame) => frame.particleMs);
    const average = (list) => list.reduce((sum, value) => sum + value, 0) / (list.length || 1);
    const max = (list) => Math.max(0, ...list);
    const stats = getStats();

    const lines = [
        `fps ${(windowFrames.length * 1000 / spanMs).toFixed(0)}  gap med ${gaps[Math.floor(gaps.length / 2)]?.toFixed(1)} max ${max(gaps).toFixed(1)}`,
        `loop avg ${average(loops).toFixed(2)} max ${max(loops).toFixed(2)}`,
        `particles avg ${average(particles).toFixed(2)} max ${max(particles).toFixed(2)} n=${stats.particles ?? '?'}`,
        `tier ${stats.tier ?? '?'}  lenis ${stats.lenis ? 'on' : 'off'}`,
        `long frames (>= ${LONG_FRAME_MS}ms), newest first:`,
        ...longFrames.map((frame) => `${frame.at.toFixed(2)}s ${Math.round(frame.gap)}ms loop ${frame.loopMs.toFixed(1)} | ${frame.mark}`),
    ];

    overlay.textContent = lines.join('\n');
}
