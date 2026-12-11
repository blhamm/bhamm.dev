import { onMotionTier } from '@/performance.js';

const canvas = document.getElementById('particles');
const ctx = canvas ? canvas.getContext('2d') : null;
const smallScreenQuery = window.matchMedia('(max-width: 767px)');

function hardwareIsLowPower() {
	if (navigator.connection?.saveData) return true;
	if (navigator.deviceMemory && navigator.deviceMemory <= 4) return true;
	if (navigator.hardwareConcurrency && navigator.hardwareConcurrency <= 4) return true;
	return false;
}

// A full-resolution canvas is what stalls the GPU on a phone. Cap the
// backing store, and the body count, on small or low-power devices.
const DPR = Math.min(window.devicePixelRatio || 1, (smallScreenQuery.matches || hardwareIsLowPower()) ? 1 : 2);
const BASE_SPEED = 1 * DPR;
const SPEED_MULTIPLIER = 60;
const SPEED_VARIATION = 1.25 * DPR;
const PARTICLE_MAX = 184; // Optimized for reduced CPU/battery usage
// Lite keeps the same feel with fewer bodies. Collisions scale with density,
// so this trims more than a third of the physics as well as the draws.
const PARTICLE_MAX_LITE = 120;
const PARTICLE_MAX_SMALL = 48;
const PARTICLE_MAX_LOW = 64;
const PARTICLE_SPAWN_RATE = (1000 / 60);
let particleMax = PARTICLE_MAX;
let burstMax = particleMax * 2;

function capFor(tier) {
	let max = tier === 'lite' ? PARTICLE_MAX_LITE : PARTICLE_MAX;
	if (smallScreenQuery.matches) max = Math.min(max, PARTICLE_MAX_SMALL);
	else if (hardwareIsLowPower() || tier === 'lite') max = Math.min(max, PARTICLE_MAX_LOW);
	return max;
}
const CELL_SIZE = 80 * DPR;
const particleBitmapCache = new Map();
const BITMAP_WARMUP_BATCH_SIZE = 2;
const PARTICLE_CHARS = [
	'\\u0025',               // %
	'\\u0024',               // $
	'\\u0040',               // @
	'\\u002A',               // *
	'\\u0026',               // &
	'\\u0023',               // #
	'\\u0027',               // '
	'\\u0022',               // "
	// '\\u007C',               // |
	'\\u003B',               // ;
	'\\u002C',               // ,
	'\\u003A',               // :
	'\\u0028\\u0029',        // ()
	'\\u003F\\u003F',        // ?? (nullish coalescing)
	'\\u0021\\u0021',        // ! (logical NOT
	'\\u003D\\u003E',        // => (arrow func operator)
	'\\u0026\\u0026',        // && (logical AND)
	// '\\u007C\\u007C',        // || (logical OR)
	'\\u005E',               // ^ (bitwise XOR)
	'\\u007E',               // ~ (bitwise NOT)
	'\\u003C\\u003C',        // <<
	'\\u003E\\u003E',        // >>
	'\\u002B\\u002B',        // ++
	'\\u002D\\u002D',        // --
	'\\u002B\\u003D',        // +=
	'\\u002D\\u003D',        // -=
	'\\u003D\\u003D',        // ==
	'\\u003D\\u003D\\u003D', // ===
	'\\u0021\\u003D',        // !=
	'\\u0021\\u003D\\u003D', // !==
	'\\u005B\\u005D',        // []
	'\\u007B\\u007D',        // {}
	'\\u003C\\u002F\\u003E', // </>  (self-closing tag placeholder)
];
let traces = [];
let logTimer = 0;
let physicsAccumulator = 0;
const PHYSICS_STEP = 1000 / 60; // 60Hz physics step matching render frame rate
let gridCols = 0;
let gridRows = 0;
let grid = [];
let particleSpawnAccumulator = 0;
let particles = new Array(PARTICLE_MAX * 2);

let currentTier = 'full';
onMotionTier((tier) => {
	currentTier = tier;
	particleMax = capFor(tier);
	burstMax = particleMax * 2;
});
smallScreenQuery.addEventListener?.('change', () => {
	particleMax = capFor(currentTier);
	burstMax = particleMax * 2;
});
let particleCount = 0;
let needsClear = true;
let staticDrawn = false;
let mouse = { x: null, y: null };
let lastTime = 16.66;
let cw = 0;
let ch = 0;
let isHeroVisible = true;
let tabVisible = document.visibilityState !== 'hidden';
const reduceMotionQuery = window.matchMedia?.('(prefers-reduced-motion: reduce)');
let bitmapWarmupFrame = null;
let bitmapWarmupIndex = 0;
let bitmapWarmupComplete = false;
let bitmapFontsReady = false;
let bitmapFontsWaiting = false;

// Intersection Observer for viewport visibility culling (zero CPU when hero is out of view)
const heroEl = document.getElementById('hero');
if (heroEl && typeof IntersectionObserver !== 'undefined') {
	const heroObserver = new IntersectionObserver((entries) => {
		entries.forEach(entry => {
			isHeroVisible = entry.isIntersecting;
		});
	}, { threshold: 0 });
	heroObserver.observe(heroEl);
}

document.addEventListener('visibilitychange', () => {
	tabVisible = document.visibilityState !== 'hidden';
	if (tabVisible && reduceMotionQuery?.matches) staticDrawn = false;
});

/** Whether the hero is on screen, shared so app.js needs no second observer. */
export function heroInView() {
	return isHeroVisible;
}

/** Live particle count, for the ?debug=trace overlay. */
export function particleTotal() {
	return particleCount;
}

//Listeners
window.addEventListener('resize', resizeCanvas);

export function emitFromElement(el, e = null) {
	if (!el || !ctx) return;
	const rect = el.getBoundingClientRect();
	const canvasRect = canvas ? canvas.getBoundingClientRect() : { left: 0, top: 0 };

	let x, y;

	if (e) {
		const touch = (e.touches && e.touches[0]) || (e.changedTouches && e.changedTouches[0]);
		const clientX = e.clientX !== undefined ? e.clientX : (touch ? touch.clientX : null);
		const clientY = e.clientY !== undefined ? e.clientY : (touch ? touch.clientY : null);

		if (clientX !== null && clientY !== null) {
			x = (clientX - canvasRect.left) * DPR;
			y = (clientY - canvasRect.top) * DPR;
		}
	}

	if (x === undefined || y === undefined) {
		x = (rect.left + rect.width / 2 - canvasRect.left) * DPR;
		y = (rect.top + rect.height / 2 - canvasRect.top) * DPR;
	}

	emitParticles(x, y);
}

const emitTrigger = document.getElementById('hero-typing');
if (emitTrigger) {
	const handleEmit = (e) => emitFromElement(emitTrigger, e);
	emitTrigger.addEventListener('mouseenter', handleEmit);
	emitTrigger.addEventListener('touchend', handleEmit);
}

if (canvas) {
	canvas.addEventListener('mouseleave', () => {
		mouse.x = null;
		mouse.y = null;
	});

	// These listen on the whole document, so skip the layout read once the
	// hero is off screen. A forced layout per pointer event mid-scroll is
	// exactly the jitter Safari shows.
	document.addEventListener('mousemove', (e) => {
		if (!isHeroVisible) return;
		const rect = canvas.getBoundingClientRect();
		mouse.x = (e.clientX - rect.left) * DPR;
		mouse.y = (e.clientY - rect.top) * DPR;
	});

	document.addEventListener('touchstart', (e) => {
		if (!isHeroVisible) return;
		const touch = e.touches[0];
		if (touch && canvas) {
			const rect = canvas.getBoundingClientRect();
			mouse.x = (touch.clientX - rect.left) * DPR;
			mouse.y = (touch.clientY - rect.top) * DPR;
		}
	}, { passive: true });

	document.addEventListener('touchmove', (e) => {
		if (!isHeroVisible) return;
		const touch = e.touches[0];
		if (touch && canvas) {
			const rect = canvas.getBoundingClientRect();
			mouse.x = (touch.clientX - rect.left) * DPR;
			mouse.y = (touch.clientY - rect.top) * DPR;
		}
	}, { passive: true });

	document.addEventListener('touchend', () => {
		mouse.x = null;
		mouse.y = null;
	});

	document.addEventListener('touchcancel', () => {
		mouse.x = null;
		mouse.y = null;
	});
}

const radiusSum = (a, b) => (a.radius + b.radius) * (a.radius + b.radius);
const outOfBounds = (p) => {
	const margin = 25 * DPR;
	if (isNaN(p.x) || isNaN(p.y)) return true;
	return p.y < -margin || p.y > ch + margin || p.x < -margin || p.x > cw + margin;
};

function resizeCanvas() {
	if (!canvas || !ctx) return;
	// Match the CSS box. On iOS, window.innerHeight and 100vh are not the same
	// size, and sizing the buffer from innerHeight stretches the bitmap.
	const cssW = canvas.clientWidth || window.innerWidth;
	const cssH = canvas.clientHeight || window.innerHeight;
	const nextW = Math.max(1, Math.floor(cssW * DPR));
	const nextH = Math.max(1, Math.floor(cssH * DPR));
	if (nextW === cw && nextH === ch && canvas.width === nextW && canvas.height === nextH) return;

	cw = nextW;
	ch = nextH;
	canvas.width = cw;
	canvas.height = ch;
	ctx.setTransform(1, 0, 0, 1, 0, 0);

	particleBitmapCache.clear();
	for (let i = 0; i < particleCount; i++) {
		const p = particles[i];
		p.bitmap = getParticleBitmap(p.char);
	}

	initGrid();
	resetBitmapWarmup();
	scheduleBitmapWarmup();
	staticDrawn = false;
}

resizeCanvas();

// collision grid
function initGrid() {
	gridCols = Math.ceil(cw / CELL_SIZE);
	gridRows = Math.ceil(ch / CELL_SIZE);
	
	grid = Array.from({length: gridCols * gridRows}, () => []);
}

function populateGrid() {
	// Reset existing arrays instead of recreating
	grid.forEach(cell => cell.length = 0);
	
	for (let i = 0; i < particleCount; i++) {
		const p = particles[i];
		
		if (p.x < 0 || p.x > cw || p.y < 0 || p.y > ch) continue;
		
		const cx = Math.floor(p.x / CELL_SIZE);
		const cy = Math.floor(p.y / CELL_SIZE);
		
		// Strict bounds checking
		const ix = Math.max(0, Math.min(gridCols - 1, cx));
		const iy = Math.max(0, Math.min(gridRows - 1, cy));
		
		const gridIndex = iy * gridCols + ix;
		
		// Additional safety check
		if (gridIndex >= 0 && gridIndex < grid.length) {
			grid[gridIndex].push(p);
		}
	}
}

function resolveCollisions() {
	 for (let y = 0; y < gridRows; y++) {
		 for (let x = 0; x < gridCols; x++) {
			 const baseIdx = y * gridCols + x;
			 const cell = grid[baseIdx];
			 
			 for (let i = 0; i < cell.length; i++) {
				const a = cell[i];
				
				// same‑cell neighbors
				for (let j = i + 1; j < cell.length; j++) {
					 const b = cell[j];
					 collidePair(a, b);
				}
				
				// neighbor cells
				for (let ny = -1; ny <= 1; ny++) {
					 const row = y + ny;
					 if (row < 0 || row >= gridRows) continue;
					 for (let nx = -1; nx <= 1; nx++) {
						const col = x + nx;
						if (col < 0 || col >= gridCols) continue;
						if (ny === 0 && nx === 0) continue;
						
						const neighborIdx = row * gridCols + col; //cache
						if (neighborIdx < baseIdx) continue; //skip already checked cells
						
						const neighbor = grid[neighborIdx];
						for (let k = 0; k < neighbor.length; k++) {
							collidePair(a, neighbor[k]);
						}
					}
				}
			}
		}
	}
}

function collidePair(a, b) {
	const dx = a.x - b.x;
	const dy = a.y - b.y;
	const dist2 = dx * dx + dy * dy;
	const minDist2 = radiusSum(a, b);
	
	if (dist2 < minDist2) {
		const inv = 1 / Math.sqrt(dist2);
		const nx = dx * inv;
		const ny = dy * inv;
		
		const rel = (a.vx - b.vx) * nx + (a.vy - b.vy) * ny;
		
		if (rel < 0) {
			const impulse = -1.5 * rel;
			a.vx += impulse * nx;
			a.vy += impulse * ny;
			b.vx -= impulse * nx;
			b.vy -= impulse * ny;
		}
	}
}

function generate(deltaTime) {
	particleSpawnAccumulator += deltaTime;
	let added = 0;
	while (
		particleSpawnAccumulator >= PARTICLE_SPAWN_RATE &&
		particleCount < particleMax &&
		added < 3
		) {
		addParticle(createParticle());
		particleSpawnAccumulator -= PARTICLE_SPAWN_RATE;
		added++;
	}
}

function handleMovement(p, dt) {
	const dtFactor = (dt / 1000) * SPEED_MULTIPLIER;
	if (mouse.x !== null && mouse.y !== null) {
		const dx = p.x - mouse.x;
		const dy = p.y - mouse.y;
		const dist2 = dx * dx + dy * dy;
		const repulsionRadius = 75 * DPR;
		if (dist2 < repulsionRadius * repulsionRadius && dist2 > 0.01) {
			const inv = 1 / Math.sqrt(dist2);
			p.vx += (dx * inv * 0.5 * DPR) * dtFactor;
			p.vy += (dy * inv * 0.5 * DPR) * dtFactor;
		}
	}
	
	// Unified movement: Combine base floating speed with active velocity
	p.x += (p.vx + p.speed * Math.sin(p.angle || 0)) * dtFactor;
	p.y += (p.vy - p.speed) * dtFactor;
	
	// Use linear damping approximation for better stability and performance
	const damping = Math.max(0, 1 - 0.05 * dtFactor);
	p.vx *= damping;
	p.vy *= damping;
}

function drawParticles() {
	for (let i = 0; i < particleCount; i++) drawParticle(particles[i]);
}

function updatePhysics(dt) {
	populateGrid();
	resolveCollisions();
	generate(dt);
}

function tracePerformance(end, start) {
	traces.push(end - start);

	if (end > logTimer) {
	 logTimer = end + 1000;
	 
	 setTimeout(() => {
	  const count = traces.length;
	  const hasTraces = count > 0;
	  const avg = hasTraces ? traces.reduce((acc, val) => acc + val) / count : 0;
	  if (hasTraces) traces = [];
	  console.log(`FPS: ${count} | Frame time avg: ${avg.toFixed(2)}ms | ${particleCount} particles`);
	 }, 0);
	}
}

function drawStaticField() {
	if (!ctx || !cw || !ch) return;

	ctx.clearRect(0, 0, cw, ch);
	ctx.globalAlpha = 0.55;

	for (let i = 0; i < 16; i++) {
		const txt = decodeEscapes(PARTICLE_CHARS[i % PARTICLE_CHARS.length]);
		const bitmap = getParticleBitmap(txt);
		if (!bitmap) continue;

		const x = (i * 137 + 40) % Math.max(cw - bitmap.width, 1);
		const y = (i * 89 + 24) % Math.max(ch - bitmap.height, 1);
		ctx.drawImage(bitmap, x, y);
	}

	ctx.globalAlpha = 1;
	staticDrawn = true;
	needsClear = false;
	particleCount = 0;
}

export function particleUp(deltaTime = 0, trace = false) {
	if (!ctx || !isHeroVisible || !tabVisible) return;

	if (reduceMotionQuery?.matches) {
		physicsAccumulator = 0;
		if (!staticDrawn) drawStaticField();
		return;
	}
	
	if (particleCount === 0) {
		if (needsClear) {
			ctx.clearRect(0, 0, cw, ch);
			needsClear = false;
		}
		physicsAccumulator = 0;
		return;
	}

	// ProMotion delivers duplicate and sub-frame timestamps. Flooring those
	// at 4ms made this loop move and collide on time that never elapsed,
	// which is why locking the phone at 60Hz fixed it instantly. PHYSICS_STEP
	// is the 60Hz step this sim was tuned for. Short callbacks wait.
	const frameDt = Math.min(Math.max(deltaTime || 0, 0), 50);
	if (frameDt === 0) return;
	physicsAccumulator += frameDt;
	if (physicsAccumulator < PHYSICS_STEP) return;

	needsClear = true;
	const start = trace ? performance.now() : null;

	let steps = 0;
	while (physicsAccumulator >= PHYSICS_STEP && steps < 2) {
		physicsAccumulator -= PHYSICS_STEP;
		steps++;

		let write = 0;
		for (let i = 0; i < particleCount; i++) {
			const p = particles[i];
			if (outOfBounds(p)) continue;
			handleMovement(p, PHYSICS_STEP);
			particles[write++] = p;
		}
		particleCount = write;

		updatePhysics(PHYSICS_STEP);
	}
	if (physicsAccumulator > PHYSICS_STEP) physicsAccumulator = PHYSICS_STEP;
	
	ctx.clearRect(0, 0, cw, ch);
	drawParticles();
	
	if (trace) tracePerformance(performance.now(), start);
}


export function emitParticles(x = null, y = null) {
	if (!ctx || reduceMotionQuery?.matches) return;
	if (particleCount < burstMax) {
		const originX = x ?? (mouse.x !== null ? mouse.x : cw / 2);
		const originY = y ?? (mouse.y !== null ? mouse.y : ch / 2);
		const count = Math.floor(particleMax / 2);
		const speed = 9 * DPR;
		
		for (let i = 0; i < count; i++) {
			const angle = (Math.PI * 2 * i) / count;
			const vx = Math.cos(angle) * speed;
			const vy = Math.sin(angle) * speed;
			
			addParticle(
				createParticle(originX, originY, vx, vy),
				burstMax
			);
		}
	}
}

function addParticle(p, burstMax = 0) {
	const maxParticles = burstMax || particleMax;
	if (particleCount < maxParticles) {
		particles[particleCount++] = p;
	}
}

function createParticle(
	x = null,
	y = null,
	vx = 0,
	vy = 0,
) {
	const char = getRandomChar();
	return {
		x: x ?? Math.random() * cw,
		y: y ?? ch + 20 * DPR,
		radius: Math.random() * 8 * DPR,
		speed: BASE_SPEED + (Math.random() * SPEED_VARIATION),
		alpha: Math.random(),
		vx,
		vy,
		color: getRandomColor(),
		char,
		bitmap: getParticleBitmap(char)
	};
}

function drawParticle(p) {
	if (!ctx || !p.bitmap) return;
	// Whole device pixels skip resampling, the costliest part of drawImage
	// in Safari. At DPR 2 that is half a CSS pixel, too small to see.
	ctx.drawImage(
		p.bitmap,
		(p.x - p.bitmap.width / 2) | 0,
		(p.y - p.bitmap.height / 2) | 0
	);
}

function getRandomChar() {
	const charsLength = PARTICLE_CHARS.length;
	return decodeEscapes(PARTICLE_CHARS[Math.floor(Math.random() * charsLength)]);
}

function getParticleBitmap(txt) {
	if (particleBitmapCache.has(txt)) return particleBitmapCache.get(txt);
	const factor = DPR;
	const scale = { width: 20, height: 16 };
	const width = scale.width * factor;
	const height = scale.height * factor;
	let bitmap = null;

	if (typeof OffscreenCanvas !== 'undefined') {
		try {
			const off = new OffscreenCanvas(width, height);
			if (typeof off.transferToImageBitmap === 'function' && renderParticleBitmap(off, txt, factor, height)) {
				bitmap = off.transferToImageBitmap();
			}
		} catch {
			bitmap = null;
		}
	}

	if (!bitmap) {
		try {
			const canvasEl = document.createElement('canvas');
			canvasEl.width = width;
			canvasEl.height = height;
			if (renderParticleBitmap(canvasEl, txt, factor, height)) {
				bitmap = canvasEl;
			}
		} catch {
			bitmap = null;
		}
	}

	if (bitmap) particleBitmapCache.set(txt, bitmap);
	return bitmap;
}

function renderParticleBitmap(target, txt, factor, height) {
	const targetContext = target.getContext('2d');
	if (!targetContext) return false;

	targetContext.font = `${12 * factor}px BrandDisplay, monospace, monospace`;
	targetContext.textBaseline = 'middle';
	targetContext.antialias = 'subpixel';
	targetContext.fillStyle = getRandomColor();
	targetContext.fillText(txt, 0, height / 2);

	return true;
}

function resetBitmapWarmup() {
	if (bitmapWarmupFrame !== null) {
		cancelAnimationFrame(bitmapWarmupFrame);
		bitmapWarmupFrame = null;
	}

	bitmapWarmupIndex = 0;
	bitmapWarmupComplete = false;
}

function scheduleBitmapWarmup() {
	if (!ctx || bitmapWarmupComplete || bitmapWarmupFrame !== null || bitmapFontsWaiting) return;

	if (!bitmapFontsReady) {
		const fontsReady = document.fonts?.ready;
		if (fontsReady && typeof fontsReady.then === 'function') {
			bitmapFontsWaiting = true;
			fontsReady.then(() => {
				bitmapFontsReady = true;
				bitmapFontsWaiting = false;
				scheduleBitmapWarmup();
			}, () => {
				bitmapFontsReady = true;
				bitmapFontsWaiting = false;
				scheduleBitmapWarmup();
			});
			return;
		}

		bitmapFontsReady = true;
	}

	bitmapWarmupFrame = requestAnimationFrame(warmParticleBitmapBatch);
}

function warmParticleBitmapBatch() {
	bitmapWarmupFrame = null;
	const end = Math.min(bitmapWarmupIndex + BITMAP_WARMUP_BATCH_SIZE, PARTICLE_CHARS.length);

	while (bitmapWarmupIndex < end) {
		getParticleBitmap(decodeEscapes(PARTICLE_CHARS[bitmapWarmupIndex]));
		bitmapWarmupIndex++;
	}

	if (bitmapWarmupIndex < PARTICLE_CHARS.length) {
		scheduleBitmapWarmup();
	} else {
		bitmapWarmupComplete = true;
		if (reduceMotionQuery?.matches) {
			staticDrawn = false;
			drawStaticField();
		}
	}
}

function decodeEscapes(esc) {
	if (!esc.includes('\\u')) return esc;
	const raw = esc.replace(/^\\\\/, '');
	const parts = raw.split('\\u').filter(Boolean);
	return parts
		.map(hex => String.fromCharCode(parseInt(hex, 16)))
		.join('');
}

function getRandomColor() {
	const materialLighterColors = [
		'#0090f7', // royal
		'#ba62fc', // purple
		'#f2416b', // magenta
		'#f55600', // orange
		'#c3e88d', // green
    '#ffcb6b', // yellow
    '#f07178', // red
    '#82aaff', // blue
    '#c792ea', // lavender
    '#89ddff', // teal
	]; //ff80ab
	return materialLighterColors[
		Math.floor(Math.random() * materialLighterColors.length)
  ];
}

scheduleBitmapWarmup();

// The canvas starts transparent in CSS. Reveal it once this module runs so
// the field fades in after the hero text has already painted.
if (canvas) {
	const reveal = () => canvas.classList.add('is-ready');

	if (reduceMotionQuery?.matches) {
		reveal();
	} else {
		requestAnimationFrame(reveal);
	}
}
