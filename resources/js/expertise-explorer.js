/**
 * State and behavior for the expertise explorer (resources/views/components/expertise-explorer).
 * A vertical tab list on desktop with a marker that slides beside the selected row; on phones a
 * list that opens one panel at a time, steps by swipe, and keeps #expertise/{key} in the URL so
 * the back button and shared links land on an area.
 *
 * @param {{ keys: string[], colors: Record<string, string> }} areas
 */
window.expertiseExplorer = function ({ keys, colors }) {
    return {
        selected: keys[0],
        pressed: null,
        pressedTimer: null,
        open: false,
        keys,
        colors,
        connector: { left: 0, height: 0, top: 0, size: 0, visible: false },
        hashSync: false,
        areaFromHash() {
            const match = (window.location.hash || '').match(/^#expertise\/([a-z0-9-]+)$/);
            if (!match || !this.keys.includes(match[1])) return null;
            return match[1];
        },
        applyAreaHash() {
            const key = this.areaFromHash();
            if (!key) return false;
            this.hashSync = true;
            this.selected = key;
            if (window.innerWidth < 1024) this.open = true;
            this.hashSync = false;
            return true;
        },
        writeAreaHash(key) {
            const next = '#expertise/' + key;
            if (window.location.hash === next) return;
            history.pushState({ expertise: key }, '', next);
        },
        init() {
            this.$watch('selected', (key) => {
                this.$nextTick(() => {
                    window.dispatchEvent(new CustomEvent('expertise:shown'));
                    requestAnimationFrame(() => this.updateConnector());
                });
                if (!this.hashSync) this.writeAreaHash(key);
            });
            new ResizeObserver(() => this.updateConnector()).observe(this.$root);
            document.fonts?.ready.then(() => this.updateConnector());
            if (this.applyAreaHash()) {
                const land = () => window.sectionScroll?.scrollToSection('expertise', { immediate: true });
                requestAnimationFrame(land);
                document.fonts?.ready.then(land);
                window.addEventListener('load', land, { once: true });
            }
            window.addEventListener('hashchange', () => this.applyAreaHash());
            window.addEventListener('popstate', () => {
                if (this.applyAreaHash()) return;
                if (window.location.hash !== '' && window.location.hash !== '#expertise') return;
                this.hashSync = true;
                this.open = false;
                this.selected = this.keys[0];
                this.hashSync = false;
            });
        },
        updateConnector() {
            if (window.innerWidth < 1024) {
                this.connector.visible = false;
                return;
            }
            const offsetWithinRoot = (element) => {
                let top = 0, left = 0;
                for (let node = element; node && node !== this.$root; node = node.offsetParent) {
                    top += node.offsetTop + (node.offsetParent !== this.$root ? node.offsetParent?.clientTop ?? 0 : 0);
                    left += node.offsetLeft + (node.offsetParent !== this.$root ? node.offsetParent?.clientLeft ?? 0 : 0);
                }
                return { top, left };
            };
            const row = document.getElementById('expertise-tab-' + this.selected);
            const rowOffset = offsetWithinRoot(row);
            const panelOffset = offsetWithinRoot(this.$refs.detail);
            const top = rowOffset.top;
            const size = row.offsetHeight;
            const animate = this.connector.visible && window.gsap && !window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            // The shared hairline sits one pixel left of the panel.
            Object.assign(this.connector, { left: panelOffset.left - 1, height: this.$root.offsetHeight, visible: true });

            if (animate) {
                window.gsap.to(this.connector, { top, size, duration: 0.45, ease: 'power3.inOut', overwrite: true });
            } else {
                Object.assign(this.connector, { top, size });
            }
        },
        focusArea(step) {
            const current = this.keys.indexOf(this.selected);
            const next = step === 'first' ? 0 : step === 'last' ? this.keys.length - 1 : (current + step + this.keys.length) % this.keys.length;
            this.selected = this.keys[next];
            document.getElementById('expertise-tab-' + this.selected).focus();
            this.pressed = step;
            clearTimeout(this.pressedTimer);
            this.pressedTimer = setTimeout(() => this.pressed = null, 160);
        },
        showArea(key) {
            this.selected = key;
            if (window.innerWidth >= 1024) return;
            this.open = true;
            this.$nextTick(() => this.scrollToTop());
        },
        showList() {
            this.open = false;
            this.$nextTick(() => this.scrollToTop());
        },
        swipe: null,
        stepArea(step) {
            const current = this.keys.indexOf(this.selected);
            this.selected = this.keys[(current + step + this.keys.length) % this.keys.length];
            this.$nextTick(() => {
                this.scrollToTop();
                this.slideIn(step);
            });
        },
        slideIn(step) {
            if (!window.gsap || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
            const panel = document.getElementById('expertise-panel-' + this.selected);
            window.gsap.fromTo(panel, { x: 28 * step, opacity: 0 }, { x: 0, opacity: 1, duration: 0.32, ease: 'power2.out', overwrite: true, clearProps: 'transform,opacity' });
        },
        swipeStart(event) {
            this.swipe = null;
            if (window.innerWidth >= 1024 || event.touches.length !== 1) return;
            const touch = event.touches[0];
            // The screen edges belong to the browser and the OS: iOS and Android swipe in from them for back and forward.
            if (touch.clientX < 24 || touch.clientX > window.innerWidth - 24) return;
            this.swipe = { x: touch.clientX, y: touch.clientY };
        },
        swipeEnd(event) {
            if (!this.swipe) return;
            const touch = event.changedTouches[0];
            const dx = touch.clientX - this.swipe.x;
            const dy = touch.clientY - this.swipe.y;
            this.swipe = null;
            // Clearly sideways only, so a scroll that drifts never flips the panel.
            if (Math.abs(dx) < 56 || Math.abs(dx) < Math.abs(dy) * 1.5) return;
            this.stepArea(dx < 0 ? 1 : -1);
        },
        scrollToTop() {
            if (this.$root.getBoundingClientRect().top >= 64) return;
            window.sectionScroll?.scrollToSection('expertise', { immediate: true });
        },
    };
};
