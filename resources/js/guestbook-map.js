import { load } from '@apple/mapkit-loader';
import { isSafari } from '@/performance.js';

window.guestbookMap = function (points) {
    return {
        map: null,
        observer: null,
        visibilityObserver: null,
        allAnnotations: [],
        showSignees: true,
        showVisitors: true,
        points: points,
        isActivated: false,

        /**
         * MapKit builds a WebGL map and then keeps fetching tiles, so it stays
         * unloaded until the guestbook is actually on screen, or until the
         * visitor clicks the map (the overlay sets isActivated).
         */
        init() {
            const start = () => {
                if (this.map || this._starting) return;

                this._starting = true;
                this.visibilityObserver?.disconnect();
                this.visibilityObserver = null;
                this.mountMap();
            };

            this.$watch('isActivated', (active) => {
                if (active) start();
            });

            if (typeof IntersectionObserver === 'undefined') {
                start();

                return;
            }

            this.visibilityObserver = new IntersectionObserver((entries) => {
                if (entries.some((entry) => entry.isIntersecting)) start();
            }, { rootMargin: '0px', threshold: 0.05 });
            this.visibilityObserver.observe(this.$el);
        },

        async mountMap() {
            const el = this.$refs.map;
            const meta = document.querySelector('meta[name="apple-mapkit-token"]');
            const token = meta ? meta.content : null;

            if (!token) {
                console.error('Apple MapKit token meta tag not found');
                return;
            }

            try {
                await load({ 
                    token,
                    libraries: ['map', 'annotations']
                });
                const mapkit = window.mapkit;

                this.applyThemeStyles = (isDark) => {
                    if (!this.map) return;
                    
                    const waterColor = isDark ? "#292D3E" : "#fefefe";
                    this.map.colorScheme = isDark ? mapkit.ColorScheme.Dark : mapkit.ColorScheme.Light;

                    try {
                        // Attempt MapKit JS v6 custom styling for water
                        if (mapkit.MapStyle) {
                            const style = new mapkit.MapStyle({
                                overrides: {
                                    water: {
                                        fillColor: waterColor
                                    }
                                }
                            });
                            
                            if (mapkit.StandardMapConfiguration) {
                                this.map.configuration = new mapkit.StandardMapConfiguration({ style });
                            } else if (this.map.configuration) {
                                this.map.configuration.style = style;
                            }
                        }
                    } catch (e) {
                        console.warn('MapKit custom styling failed:', e);
                    }
                };

                // Initialize map
                const isDarkInitial = document.documentElement.classList.contains('dark');
                
                this.map = new mapkit.Map(el, {
                    colorScheme: isDarkInitial ? mapkit.ColorScheme.Dark : mapkit.ColorScheme.Light,
                    showsPointsOfInterest: false,
                    showsMapTypeControl: false,
                    showsZoomControl: false,
                    showsCompass: mapkit.FeatureVisibility.Hidden,
                    showsUserLocationControl: false,
                    showsUserLocation: false,
                    padding: new mapkit.Padding(20, 20, 20, 20),
                    // Initially disabled, activated on click
                    isScrollEnabled: false,
                    isZoomEnabled: false
                });

                // Activation logic
                this.$watch('isActivated', (val) => {
                    if (!this.map) return;
                    
                    this.map.isScrollEnabled = val;
                    this.map.isZoomEnabled = val;

                    if (val) {
                        // When activated, stop Lenis if mouse is over (or immediately on mobile)
                        // to allow map interaction without page scrolling
                        if (window.matchMedia('(min-width: 1024px)').matches) {
                            // On desktop, only stop if mouse is actually over the map
                            // This allows activation then moving mouse out to scroll page
                            const isHovered = el.matches(':hover');
                            if (isHovered) {
                                window.lenis?.stop();
                            }
                        } else {
                            // On mobile, stop Lenis when activated to allow panning
                            window.lenis?.stop();
                        }
                    } else {
                        // When deactivated, restart Lenis
                        window.lenis?.start();
                    }
                });

                // Desktop: Stop/Start Lenis on hover ONLY if activated
                el.addEventListener('mouseenter', () => {
                    if (this.isActivated && window.matchMedia('(min-width: 1024px)').matches) {
                        window.lenis?.stop();
                    }
                });

                el.addEventListener('mouseleave', () => {
                    if (this.isActivated) {
                        window.lenis?.start();
                    }
                });

                // An active map owns the wheel, so the page never scrolls
                // under it. MapKit zooms on the wheel in Chrome, but pans on
                // it in Safari, so Safari zooms here instead, toward the
                // cursor. Pinch (ctrlKey wheel) still goes to MapKit.
                el.addEventListener('wheel', (event) => {
                    if (!this.isActivated) return;

                    event.preventDefault();

                    if (isSafari && !event.ctrlKey) {
                        event.stopPropagation();
                        this.zoomToward(event);
                    }
                }, { passive: false, capture: true });

                // Mobile: Ensure Lenis is stopped when interacting with activated map
                el.addEventListener('touchstart', () => {
                    if (this.isActivated) {
                        window.lenis?.stop();
                    }
                }, { passive: true });

                this.applyThemeStyles(isDarkInitial);

                // Watch for theme changes from the parent Alpine scope
                this.$watch('darkMode', (val) => {
                    this.applyThemeStyles(val);
                });

                // Watch for points changes
                this.$watch('points', (newPoints) => {
                    this.refreshAnnotations(newPoints);
                });

                // Initial annotations
                this.refreshAnnotations(this.points);

                // Default tight global view
                if (this.allAnnotations.length === 0) {
                    this.map.region = new mapkit.CoordinateRegion(
                        new mapkit.Coordinate(20, 0),
                        new mapkit.CoordinateSpan(90, 180)
                    );
                }

                // Rounded corners come from the container CSS clip-path. Clipping
                // every MapKit div on each DOM mutation gave iOS dozens of
                // masked layers to composite while scrolling past the map.

            } catch (error) {
                console.error('Failed to initialize Apple MapKit:', error);
            }
        },

        refreshAnnotations(newPoints) {
            if (!this.map || !window.mapkit) return;
            const mapkit = window.mapkit;

            // Remove existing
            this.map.removeAnnotations(this.allAnnotations);

            // Create new
            this.allAnnotations = (newPoints || []).map(point => {
                const coordinate = new mapkit.Coordinate(point.lat, point.lng);
                const isSignee = point.type === 'signee';
                
                const annotation = new mapkit.MarkerAnnotation(coordinate, {
                    title: isSignee ? point.name : (point.city ? `${point.city}, ${point.state || ''}` : 'Global Visitor'),
                    subtitle: isSignee ? (point.message || 'Thanks for stopping by!') : 'Recently active on the site.',
                    color: isSignee ? "#82aaff" : "#c3e88d",
                    glyphText: "●",
                    displayPriority: isSignee ? mapkit.AnnotationDisplayPriority.High : mapkit.AnnotationDisplayPriority.Low
                });
                
                annotation.data = point;
                return annotation;
            });

            this.updateVisibleAnnotations();

            // Zoom to show all if points changed significantly
            if (this.allAnnotations.length > 0) {
                this.map.showItems(this.allAnnotations, {
                    animate: true,
                    padding: new mapkit.Padding(100, 40, 100, 40)
                });
            }
        },

        toggleLayer(type) {
            if (type === 'signee') {
                this.showSignees = !this.showSignees;
            } else if (type === 'visitor') {
                this.showVisitors = !this.showVisitors;
            }
            this.updateVisibleAnnotations();
        },

        updateVisibleAnnotations() {
            if (!this.map) return;
            
            this.map.removeAnnotations(this.map.annotations);
            
            const visible = this.allAnnotations.filter(annotation => {
                const type = annotation.data.type;
                if (type === 'signee') return this.showSignees;
                if (type === 'visitor') return this.showVisitors;
                return true;
            });
            
            this.map.addAnnotations(visible);
        },

        /**
         * Zooms the map by the wheel delta, keeping the coordinate under the
         * cursor in place. Line-mode deltas are scaled to pixels.
         */
        zoomToward(event) {
            const mapkit = window.mapkit;
            if (!this.map || !mapkit) return;

            const delta = event.deltaMode === 1 ? event.deltaY * 16 : event.deltaY;
            const factor = Math.exp(Math.max(-100, Math.min(100, delta)) * 0.005);
            const range = this.map.cameraZoomRange;
            const minDistance = range?.minCameraDistance || 500;
            const maxDistance = Number.isFinite(range?.maxCameraDistance) ? range.maxCameraDistance : 40000000;
            const distance = Math.min(maxDistance, Math.max(minDistance, this.map.cameraDistance * factor));
            const applied = distance / this.map.cameraDistance;

            if (applied === 1) return;

            const anchor = this.map.convertPointOnPageToCoordinate(new DOMPoint(event.pageX, event.pageY));
            const center = this.map.center;

            this.map.cameraDistance = distance;
            this.map.center = new mapkit.Coordinate(
                anchor.latitude + (center.latitude - anchor.latitude) * applied,
                anchor.longitude + (center.longitude - anchor.longitude) * applied,
            );
        },

        destroy() {
            if (this.visibilityObserver) this.visibilityObserver.disconnect();
            if (this.observer) this.observer.disconnect();
            if (this.map) {
                this.map.destroy();
                this.map = null;
            }
        }
    };
}
