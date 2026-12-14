<!DOCTYPE html>
<!--suppress ALL -->
<html
	lang="{{ str_replace('_', '-', app()->getLocale()) }}"
	x-data="{
        darkMode: document.documentElement.classList.contains('dark'),
        init() {
            // The head script paints the class before Alpine. This only keeps the
            // class in step afterwards. The toggle writes localStorage; a system
            // change must not, or it would become a permanent override.
            this.$watch('darkMode', (val) => {
                document.documentElement.classList.toggle('dark', val);
            });
            document.documentElement.addEventListener('theme-system', (event) => {
                this.darkMode = event.detail;
            });
        },
    }"
	:class="{ dark: darkMode }"
>
<head>
	<x-home.seo/>
</head>
<body class="min-h-screen antialiased">
<a href="#about" class="bg-pale-night-blue text-pale-night-black sr-only z-[100] px-4 py-3 font-medium focus:not-sr-only focus:fixed focus:top-3 focus:left-3">Skip to content</a>
<canvas id="particles" class="pointer-events-none absolute top-0 left-0 h-(--stable-svh) w-full z-0" aria-hidden="true"></canvas>

<main id="app" class="relative z-10">
	<x-frame-rails/>
	<x-home.hero/>

	<x-header/>

	<x-content>
		<div class="relative z-20 space-y-24 md:pb-24">
			<x-home.about/>

			<x-frame-rule flush/>

			{{-- No visible title: the terminal introduces itself, and About runs straight into it. The
			     negative top margin lands the explorer's top border on the rule under About, so the two
			     draw one line, and mb-12 makes the rule below its bottom line. The heading stays for
			     screen readers' section list. --}}
			<section id="expertise" class="relative -mt-[calc(3rem+1px)] mb-12" aria-labelledby="expertise-heading">
				<h2 id="expertise-heading" class="sr-only">Expertise</h2>
				<div class="relative overflow-hidden">

					<x-expertise-explorer/>

				</div>
			</section>

			<x-frame-rule/>

			<x-home.brands/>

			<x-frame-rule/>

			{{-- mb-12 beats space-y-24 so the rule below sits flush on the map's bottom edge. --}}
			<section id="guestbook" class="relative mx-auto mb-12 w-full max-w-7xl px-4 sm:px-6 lg:px-8">
				<livewire:guestbook-map />
			</section>

			<x-frame-rule/>

			<x-home.tool-kit/>

			<x-frame-rule/>

			{{-- Ship It closer, the last beat before the footer --}}
			<x-ship-it-finale/>

		</div>
	</x-content>

	<x-footer/>
</main>

	<x-home.guestbook-modal :signee-id="$guestbookSigneeId" :open="$opensGuestbookForm"/>

	<x-home.privacy-modal/>

	<x-flash-message/>

{{-- Flux's own tag is parser-blocking. Defer it. Livewire's tag is deferred in AppServiceProvider. --}}
{!! str_replace('<script ', '<script defer ', app('flux')->scripts()) !!}
@stack('scripts')

</body>
</html>
