/**
 * Motion tier governor.
 *
 * "full" is the designed experience. "lite" keeps every effect but drops the
 * work a struggling device pays for every frame: smooth wheel scrolling,
 * backdrop blur on repeated cards, the hero gradient repaint and part of the
 * particle budget.
 *
 * There is no API for Low Power Mode, so this measures instead. Low Power Mode
 * caps requestAnimationFrame at 30Hz on iOS and macOS, and a slow device misses
 * frames on its own, so both show up as long frame intervals. Reduced motion
 * stays separate and is handled where each effect lives.
 *
 * Force a tier for testing with ?motion=lite or ?motion=full.
 */

/**
 * Desktop Safari and every iOS browser are WebKit, which falls behind Chrome
 * and Firefox on main-thread scrolling and canvas work. Other browsers name
 * Safari in their user agent too, so they are excluded by name.
 */
export const isSafari = /^((?!chrome|chromium|crios|fxios|edg|opr|android).)*safari/i.test(navigator.userAgent);

if (isSafari) {
    document.documentElement.dataset.engine = 'webkit';
}

const listeners = new Set();
const GRACE_MS = 2000;
const WINDOW_MS = 1000;
const SLOW_FRAME_MS = 25;
const FAST_FRAME_MS = 18;
const STRIKES_TO_DOWNGRADE = 2;
const WINDOWS_TO_RECOVER = 8;
const MAX_DOWNGRADES = 2;

let tier = 'full';
let locked = false;
let downgrades = 0;
let strikes = 0;
let recoveries = 0;
let samples = [];
let windowStart = 0;
let startedAt = 0;

/** @returns {'full'|'lite'} */
export function motionTier() {
    return tier;
}

export function isLite() {
    return tier === 'lite';
}

/** Calls fn now and whenever the tier changes. Returns an unsubscribe function. */
export function onMotionTier(fn) {
    listeners.add(fn);
    fn(tier);

    return () => listeners.delete(fn);
}

function setTier(next, reason) {
    if (next === tier) {
        return;
    }

    tier = next;
    document.documentElement.dataset.motion = next;
    listeners.forEach((fn) => fn(next));

    if (import.meta.env.DEV) {
        console.info(`[motion] ${next} (${reason})`);
    }
}

function initialTier() {
    const forced = new URLSearchParams(window.location.search).get('motion');

    if (forced === 'lite' || forced === 'full') {
        locked = true;

        return [forced, 'forced by query'];
    }

    const connection = navigator.connection;

    if (connection?.saveData) {
        return ['lite', 'save data'];
    }

    if (navigator.deviceMemory && navigator.deviceMemory <= 2) {
        return ['lite', 'low device memory'];
    }

    if (navigator.hardwareConcurrency && navigator.hardwareConcurrency <= 2) {
        return ['lite', 'few cores'];
    }

    return ['full', 'default'];
}

function median(values) {
    const sorted = [...values].sort((a, b) => a - b);

    return sorted[Math.floor(sorted.length / 2)];
}

function evaluateWindow() {
    if (samples.length < 10) {
        return;
    }

    const typical = median(samples);

    if (tier === 'full') {
        strikes = typical > SLOW_FRAME_MS ? strikes + 1 : 0;

        if (strikes >= STRIKES_TO_DOWNGRADE) {
            strikes = 0;
            downgrades++;
            setTier('lite', `median frame ${typical.toFixed(1)}ms`);
        }

        return;
    }

    // A second downgrade means lite is what this device can hold. Stop
    // flipping back and forth for the rest of the visit.
    if (downgrades >= MAX_DOWNGRADES) {
        return;
    }

    recoveries = typical < FAST_FRAME_MS ? recoveries + 1 : 0;

    if (recoveries >= WINDOWS_TO_RECOVER) {
        recoveries = 0;
        setTier('full', `median frame ${typical.toFixed(1)}ms`);
    }
}

/**
 * Feed this every ticker frame with the frame interval in milliseconds.
 * Hidden tabs and long stalls (tab switches, debugger pauses) are ignored.
 */
export function sampleFrame(time, deltaTime) {
    if (locked || document.hidden || deltaTime <= 0 || deltaTime > 250) {
        return;
    }

    if (!startedAt) {
        startedAt = time;
        windowStart = time;
    }

    if (time - startedAt < GRACE_MS) {
        windowStart = time;

        return;
    }

    samples.push(deltaTime);

    if (time - windowStart >= WINDOW_MS) {
        evaluateWindow();
        samples = [];
        windowStart = time;
    }
}

document.addEventListener('visibilitychange', () => {
    samples = [];
    strikes = 0;
    recoveries = 0;
    windowStart = 0;
    startedAt = 0;
});

const [startTier, reason] = initialTier();
document.documentElement.dataset.motion = 'full';
setTier(startTier, reason);
