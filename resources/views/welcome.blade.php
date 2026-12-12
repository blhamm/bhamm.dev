<!DOCTYPE html>
<!--suppress ALL -->
<html
	lang="{{ str_replace('_', '-', app()->getLocale()) }}"
	x-data="{
        darkMode: document.documentElement.classList.contains('dark'),
        init() {
            this.$watch('darkMode', (val) => {
                if (val) {
                    document.documentElement.classList.add('dark');
                    localStorage.setItem('theme', 'dark');
                } else {
                    document.documentElement.classList.remove('dark');
                    localStorage.setItem('theme', 'light');
                }
            });
        },
    }"
	:class="{ dark: darkMode }"
>
<head>
	@php
		$seoTitle = 'Brandon Hamm | Senior Product Engineer';
		$seoDescription = 'Brandon Hamm is a Senior Product Engineer building enterprise Laravel platforms: APIs, queues, observability, and the interfaces that tie them together.';
		$seoUrl = rtrim(config('app.url'), '/').'/';
		$seoImage = $seoUrl.'images/og.png';
		$seoPerson = [
			'@context' => 'https://schema.org',
			'@type' => 'Person',
			'name' => 'Brandon Hamm',
			'jobTitle' => 'Senior Product Engineer',
			'url' => $seoUrl,
			'image' => $seoImage,
			'description' => $seoDescription,
			'knowsAbout' => ['PHP', 'Laravel', 'Livewire', 'TypeScript', 'Vue', 'React', 'Tailwind CSS', 'PostgreSQL', 'MySQL', 'Redis', 'REST API design', 'OAuth2', 'Event-driven architecture', 'Docker', 'AWS', 'Terraform', 'CI/CD', 'Observability', 'OpenTelemetry', 'Design systems', 'Pest', 'PHPStan'],
			'hasOccupation' => [
				'@type' => 'Occupation',
				'name' => 'Senior Product Engineer',
				'occupationalCategory' => '15-1252.00 Software Developers',
				'description' => 'Full-stack product engineer leading enterprise Laravel platforms end to end, 18+ years building for the web.',
				'skills' => 'PHP, Laravel, TypeScript, Vue, React, PostgreSQL, Redis, AWS, Docker, Terraform, CI/CD, observability, API design, OAuth2',
			],
			'sameAs' => ['https://github.com/blhamm', 'https://www.linkedin.com/in/blhamm/'],
		];
	@endphp
	@include('partials.head', ['title' => $seoTitle])
	<meta name="description" content="{{ $seoDescription }}">
	<meta name="author" content="Brandon Hamm">
	<link rel="canonical" href="{{ $seoUrl }}">
	<meta property="og:type" content="profile">
	<meta property="og:site_name" content="{{ config('app.name') }}">
	<meta property="og:title" content="{{ $seoTitle }}">
	<meta property="og:description" content="{{ $seoDescription }}">
	<meta property="og:url" content="{{ $seoUrl }}">
	<meta property="og:image" content="{{ $seoImage }}">
	<meta property="og:image:width" content="1200">
	<meta property="og:image:height" content="630">
	<meta property="og:image:alt" content="Brandon Hamm, Senior Product Engineer">
	<meta property="profile:first_name" content="Brandon">
	<meta property="profile:last_name" content="Hamm">
	<meta name="twitter:card" content="summary_large_image">
	<meta name="twitter:title" content="{{ $seoTitle }}">
	<meta name="twitter:description" content="{{ $seoDescription }}">
	<meta name="twitter:image" content="{{ $seoImage }}">
	<script type="application/ld+json">{!! json_encode($seoPerson, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
</head>
<body class="min-h-screen antialiased">
<canvas id="particles" class="pointer-events-none absolute top-0 left-0 h-screen w-full z-0" aria-hidden="true"></canvas>

<main id="app" class="relative z-10">
	<x-frame-rails/>
	{{-- Intro Section --}}
	<section id="hero" class="relative flex h-screen flex-col items-center justify-end overflow-hidden">
		{{-- Avatar and name. pb-15 holds the room the old scroll chevron took (44px plus the 16px gap),
		     so the name and the terminal below stay where they were. --}}
		<div class="z-20 mb-8 md:mb-4 flex flex-col items-center gap-4 pb-15 text-center">
			{{-- Avatar off for a look without it; the JS skips the reveal when it's missing.
			<div class="avatar-container relative w-40 h-40 md:w-48 md:h-48 scale-0 opacity-0">
				<div class="gradient opacity-0"></div>
				<div id="avatar" class="opacity-0">
					<img
						src="/images/me2-1024.webp"
						alt="Brandon Hamm"
						width="1024"
						height="1102"
						fetchpriority="high"
					/>
				</div>
			</div>
			--}}
			<div class="hero-identity">
				<p class="font-brand text-pale-night-black dark:text-pale-night-white text-2xl font-normal md:text-4xl"><span aria-hidden="true" class="text-pale-night-blue mr-2 md:mr-3">[</span>Brandon Hamm<span aria-hidden="true" class="text-pale-night-blue ml-2 md:ml-3">]</span></p>
				<p class="font-brand text-pale-night-black/75 dark:text-pale-night-white/75 mt-2 text-sm font-medium md:text-base">Senior Product Engineer</p>
			</div>
		</div>

		{{-- Terminal Window --}}
		<div class="terminal-parallax-wrapper relative z-10 mx-auto w-full max-w-5xl translate-y-24 md:translate-y-12">
			<div
				class="terminal-window relative overflow-hidden border-t border-white/50 border-x border-white bg-white/5 shadow-[0_25px_50px_-12px_rgba(0,0,0,0.15),0_-20px_50px_-20px_rgba(0,0,0,0.1)] backdrop-blur-sm dark:border-t-white/5 dark:border-x-white/5 dark:bg-black/15 dark:shadow-[0_25px_50px_-12px_rgba(0,0,0,0.3),0_-20px_50px_-20px_rgba(0,0,0,0.4)] pb-64 -mb-64 ring-1 ring-inset ring-white/20 dark:ring-white/10">
				<div
					class="terminal-header flex items-center border-b border-zinc-200 dark:border-frame px-8 py-6">
					<div class="flex gap-3">
						<div class="h-3.5 w-3.5 rounded-full bg-[#ff5f56] shadow-inner"></div>
						<div class="h-3.5 w-3.5 rounded-full bg-[#ffbd2e] shadow-inner"></div>
						<div class="h-3.5 w-3.5 rounded-full bg-[#27c93f] shadow-inner"></div>
					</div>
				</div>
				<div class="terminal-body min-h-[320px] px-6 py-12 md:px-12 md:py-20">
					{{-- The typed lines cannot wrap and the terminal clips, so the size follows the viewport: a
				     30-character line fits from phones up, capped at 3.5rem on desktop. --}}
				<h1
						class="typing-animation visible text-pale-night-black dark:text-pale-night-white m-0 leading-tight text-[clamp(1.125rem,5vw,3.5rem)] font-bold"
						id="hero-typing"
					><span class="typing-text">Hey, glad you're here.</span></h1>
				</div>
			</div>
		</div>
	</section>

	<x-header/>

	<x-content>
		<div class="relative z-20 space-y-24 md:pb-24">
			{{-- mb-16 beats space-y-24, which Tailwind 4 applies with zero specificity, so the flush rule below sits on About's bottom edge. --}}
			{{-- Top padding is the little scroll into About. 2.2rem / 3.3rem is about 45% less than the old 4rem / 6rem. --}}
			<div class="relative mx-auto mb-16 w-full max-w-7xl px-4 pt-[2.2rem] sm:px-6 md:pt-[3.3rem] lg:px-8">
				<x-gsap-wrapper animation="scale-up" :scrub="true" end="top 45%">
					<section
						id="about"
						class="relative"
					>
						<div class="relative grid gap-10 md:h-148 md:grid-cols-[minmax(0,1.3fr)_minmax(0,1fr)]">
							<div class="flex flex-col justify-center">
								{{-- Two typed lines, one heading: the second picks up the caret once the first is typed. --}}
								<h2 class="text-pale-night-black dark:text-pale-night-white mb-5 flex flex-col items-start text-xl font-bold md:text-4xl">
									<span class="typing-animation visible">I design it, build it,</span>
									<span class="typing-animation typing-continuation caret-off">and keep it running.</span>
								</h2>
								<p class="text-pale-night-black/80 dark:text-pale-night-white/80 text-lg leading-7 text-pretty">
									Building for the web since 2008. Today I lead and ship enterprise Laravel platforms:
									interfaces people enjoy, OAuth done right, queues that don't stall, and tests under everything.
								</p>
								{{-- Two by two, or one row of three once the column is wide enough. 2008 is left to the intro line above. --}}
								<dl class="mt-7 grid grid-cols-2 gap-x-6 gap-y-6 md:grid-cols-[max-content_max-content] md:gap-x-14 xl:grid-cols-[repeat(3,max-content)] xl:gap-x-10 py-6">
									@foreach ([
										['value' => 'Enterprise', 'label' => 'Platform scale'],
										['value' => '0 → 1', 'label' => 'Idea to launch'],
										['value' => 'End-to-end', 'label' => 'Product ownership'],
									] as $stat)
										<div class="flex flex-col-reverse gap-0.5">
											<dt class="text-pale-night-black/60 dark:text-pale-night-white/60 text-sm">{{ $stat['label'] }}</dt>
											<dd class="font-brand text-pale-night-black dark:text-pale-night-white text-2xl leading-7 font-semibold">{{ $stat['value'] }}</dd>
										</div>
									@endforeach
								</dl>
								<div class="mt-8 flex flex-wrap items-center gap-5">
									{{-- The explorer sits right below, so the buttons point past it: the guestbook first, then the kit. --}}
									<x-button href="#guestbook" class="bg-pale-night-blue hover:bg-pale-night-blue/80 text-pale-night-black ring-pale-night-black/10 dark:ring-white/20 gap-2">
										Say Hi
										<flux:icon.arrow-down variant="micro" class="size-4"/>
									</x-button>
									<a href="#kit" class="group text-pale-night-black/80 hover:text-pale-night-black decoration-pale-night-blue/40 hover:decoration-pale-night-blue dark:text-pale-night-white/80 dark:hover:text-pale-night-white inline-flex items-center gap-1.5 font-medium underline underline-offset-4 transition-colors">
										See My Tool Kit
										<flux:icon.arrow-down variant="micro" class="size-4 transition-transform group-hover:translate-y-0.5"/>
									</a>
								</div>
							</div>
							{{-- Bleeds past the page padding so the photo meets the screen edge on phones and the frame rail on desktop, rather than stopping short with a hard cut. --}}
							<div class="relative -mx-4 flex items-end justify-end overflow-hidden sm:-mx-6 md:mx-0 md:-mr-6 lg:-mr-8">
								<div class="pointer-events-none absolute bottom-[18%] left-1/2 aspect-square w-4/5 -translate-x-1/2 rounded-full bg-[radial-gradient(circle,rgba(255,255,255,0.09),rgba(255,255,255,0.03)_45%,transparent_70%)] dark:bg-[radial-gradient(circle,rgba(130,170,255,0.05),rgba(130,170,255,0.015)_45%,transparent_70%)]" aria-hidden="true"></div>
								<img class="relative block h-auto w-full max-w-none md:h-135 md:w-auto" src="/images/me2-1024.webp" srcset="/images/me2-1024.webp 1024w, /images/me2.webp 2030w" sizes="(min-width: 768px) 502px, 298px" width="1024" height="1102" loading="lazy" decoding="async" alt="Brandon Hamm">
							</div>
						</div>
					</section>
				</x-gsap-wrapper>
			</div>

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

			@php
				/*
				 * Heights are optically balanced by eye: compact marks (Amex, Starbucks,
				 * Emirates, Marriott) sit at 50px and heavy wordmarks (Uber, Chase, United)
				 * come down, so each carries a similar visual weight. Phones scale by 2/3.
				 * Tone evens out stroke density: sqrt(0.3 / mean alpha inside the logo),
				 * clamped to 0.75–1.25, scales its opacity so solid marks like Amex sit
				 * back and thin ones like Cathay come forward.
				 */
				$brands = [
					['src' => 'sized/American_Express_logo-knockout.webp', 'alt' => 'American Express', 'height' => 50, 'width' => 92, 'intrinsic' => 92, 'tone' => 0.75],
					['src' => 'sized/Starbucks_Coffee_Logo-knockout.webp', 'alt' => 'Starbucks', 'height' => 50, 'width' => 92, 'intrinsic' => 92, 'tone' => 0.78],
					['src' => 'sized/Uber_logo_2018.svg.webp', 'alt' => 'Uber', 'height' => 25, 'width' => 178, 'intrinsic' => 62, 'tone' => 0.89],
					['src' => 'sized/Chase_logo_2007.svg.webp', 'alt' => 'Chase', 'height' => 20, 'width' => 268, 'intrinsic' => 50, 'tone' => 0.91],
					['src' => 'United_logo-flat.svg', 'alt' => 'United Airlines', 'height' => 25, 'width' => 300, 'intrinsic' => 72, 'tone' => 1.11],
					['src' => 'sized/Emirates_Logo.svg.webp', 'alt' => 'Emirates', 'height' => 50, 'width' => 122, 'intrinsic' => 84, 'tone' => 1.22],
					['src' => 'sized/Marriott_hotels_logo14.svg.webp', 'alt' => 'Marriott', 'height' => 50, 'width' => 112, 'intrinsic' => 88, 'tone' => 1.01],
					['src' => 'sized/Lufthansa_Logo_2018.svg.webp', 'alt' => 'Lufthansa', 'height' => 24, 'width' => 272, 'intrinsic' => 48, 'tone' => 1.08],
					['src' => 'sized/Air_Canada_2017.svg.webp', 'alt' => 'Air Canada', 'height' => 21, 'width' => 322, 'intrinsic' => 42, 'tone' => 1.2],
					['src' => 'sized/Singapore_Airlines_Logo.svg.webp', 'alt' => 'Singapore Airlines', 'height' => 19, 'width' => 372, 'intrinsic' => 38, 'tone' => 0.92],
					['src' => 'sized/Cathay_Pacific_logo.svg.webp', 'alt' => 'Cathay Pacific', 'height' => 22, 'width' => 315, 'intrinsic' => 44, 'tone' => 1.25],
				];
			@endphp
			{{-- One thin framed row on the explorer's columns: the label in the list's 25rem cell, the
			     logos to its right (side by side from tablets up). Like the explorer, it is pulled onto
			     the rule above and mb-12 lands the rule below on its bottom edge. --}}
			<section id="experience" class="relative -mt-[calc(3rem+1px)] mb-12" aria-labelledby="experience-label">
				<div class="mx-auto grid w-full max-w-7xl gap-px border-t border-zinc-200 bg-zinc-200 md:grid-cols-[minmax(0,18rem)_minmax(0,1fr)] lg:grid-cols-[minmax(0,25rem)_minmax(0,1fr)] min-[1360px]:border-x dark:border-frame dark:bg-frame">
					<div class="bg-pale-night-white dark:bg-pale-night-black flex flex-col justify-center gap-1.5 px-6 py-4 md:py-5">
						<p id="experience-label" class="font-brand text-pale-night-black/60 dark:text-pale-night-white/60 text-[13px] tracking-[0.2em] uppercase">Brands I've Shipped For</p>
						<p class="font-brand text-pale-night-black/60 dark:text-pale-night-white/60 text-sm"><span class="text-pale-night-black/45 dark:text-pale-night-white/45">//</span> Travel, finance &amp; hospitality</p>
					</div>
					<div class="bg-pale-night-white dark:bg-pale-night-black relative flex items-center overflow-hidden py-6 md:py-7">
						<x-marquee class="min-h-[calc(50px*var(--logo-scale))] [--logo-scale:0.66] md:[--logo-scale:0.84] [mask-image:linear-gradient(to_right,transparent,#000_10%,#000_90%,transparent)]">
							@foreach ($brands as $brand)
								<img
									src="/images/brands/{{ $brand['src'] }}"
									alt="{{ $brand['alt'] }}"
									width="{{ $brand['width'] }}" height="{{ $brand['intrinsic'] }}"
									loading="lazy" decoding="async"
									style="height: calc({{ $brand['height'] }}px * var(--logo-scale)); --logo-tone: {{ $brand['tone'] }}"
									class="w-auto brightness-0 opacity-[calc(0.5*var(--logo-tone))] transition-opacity hover:opacity-90 dark:invert dark:opacity-[calc(0.55*var(--logo-tone))]"
								/>
							@endforeach
						</x-marquee>
					</div>
				</div>
			</section>

			<x-frame-rule/>

			{{-- mb-12 beats space-y-24 so the rule below sits flush on the map's bottom edge. --}}
			<section id="guestbook" class="relative mx-auto mb-12 w-full max-w-7xl px-4 sm:px-6 lg:px-8">
				<livewire:guestbook-map />
			</section>

			<x-frame-rule/>

			{{-- mb-12 beats space-y-24 so the rule below is the grid's bottom line. --}}
			<div class="relative mx-auto mb-12 w-full max-w-7xl space-y-24 px-4 sm:px-6 lg:px-8">
				<section id="kit" class="space-y-8">
					<h2 class="typing-animation visible text-pale-night-black dark:text-pale-night-white text-xl font-bold md:text-3xl">
						My Tool Kit
					</h2>
					<x-gsap-wrapper animation="scale-up" :scrub="true" end="top 45%">
					<x-bento-grid>
						{{-- Featured --}}
						{{-- The laptop shows whole: beside the text on desktop, above it on phones, sized so
						     the two never overlap. A soft glow behind it, like the one behind the About
						     portrait, lifts it off the card instead of a flat color wash. --}}
						<a href="https://www.apple.com/macbook-pro/" target="_blank" rel="noopener"
						   class="group relative flex min-h-[26rem] flex-col justify-end gap-8 overflow-hidden bg-pale-night-white dark:bg-pale-night-black p-6 ring-pale-night-teal ring-inset transition-all hover:ring-2 sm:p-8 md:col-span-8 md:row-span-2 md:min-h-0 md:justify-center dark:ring-pale-night-purple">
							<div class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_at_50%_32%,rgba(130,170,255,0.16),transparent_62%)] md:bg-[radial-gradient(ellipse_at_68%_50%,rgba(130,170,255,0.16),transparent_58%)] dark:bg-[radial-gradient(ellipse_at_50%_32%,rgba(199,146,234,0.13),transparent_62%)] md:dark:bg-[radial-gradient(ellipse_at_68%_50%,rgba(199,146,234,0.13),transparent_58%)]" aria-hidden="true"></div>
							<img src="/images/kit/MacBook-Pro-1280.webp" alt="" width="1280" height="842" loading="lazy" decoding="async" class="relative mx-auto w-full max-w-md transition-transform duration-700 group-hover:scale-105 md:absolute md:inset-y-0 md:right-0 md:h-full md:w-[60%] md:max-w-none md:object-contain md:object-right md:p-8"/>
							<div class="relative z-10 md:max-w-[38%]">
								<p class="text-purple-600 dark:text-pale-night-purple mb-3 text-[13px] font-bold tracking-[0.2em] uppercase">Daily Driver</p>
								<h3 class="text-pale-night-black dark:text-pale-night-white text-2xl font-semibold">14" MacBook Pro M5</h3>
								<p class="text-pale-night-black/60 dark:text-pale-night-white/60 mt-2 text-sm leading-6">Space Black, running the macOS 27 developer beta.</p>
							</div>
						</a>

						<x-kit-card href="https://zed.dev" name="Zed" line="Fast becoming my daily editor. Nothing else feels this quick.">
							<x-slot:mark>
								<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="text-blue-700 dark:text-pale-night-blue size-10"><path d="M2.25 1.5a.75.75 0 0 0-.75.75v16.5H0V2.25A2.25 2.25 0 0 1 2.25 0h20.095c1.002 0 1.504 1.212.795 1.92L10.764 14.298h3.486V12.75h1.5v1.922a1.125 1.125 0 0 1-1.125 1.125H9.264l-2.578 2.578h11.689V9h1.5v9.375a1.5 1.5 0 0 1-1.5 1.5H5.185L2.562 22.5H21.75a.75.75 0 0 0 .75-.75V5.25H24v16.5A2.25 2.25 0 0 1 21.75 24H1.655C.653 24 .151 22.788.86 22.08L13.19 9.75H9.75v1.5h-1.5V9.375A1.125 1.125 0 0 1 9.375 8.25h5.314l2.625-2.625H5.625V15h-1.5V5.625a1.5 1.5 0 0 1 1.5-1.5h13.19L21.438 1.5z"/></svg>
							</x-slot:mark>
						</x-kit-card>

						<x-kit-card href="https://www.jetbrains.com/" name="JetBrains" line="PhpStorm and a few sibling IDEs, all in Material Pale Night.">
							<x-slot:mark>
								<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="text-pale-night-black dark:text-pale-night-white size-10"><path d="M2.345 23.997A2.347 2.347 0 0 1 0 21.652V10.988C0 9.665.535 8.37 1.473 7.433l5.965-5.961A5.01 5.01 0 0 1 10.989 0h10.666A2.347 2.347 0 0 1 24 2.345v10.664a5.056 5.056 0 0 1-1.473 3.554l-5.965 5.965A5.017 5.017 0 0 1 13.007 24v-.003H2.345Zm8.969-6.854H5.486v1.371h5.828v-1.371ZM3.963 6.514h13.523v13.519l4.257-4.257a3.936 3.936 0 0 0 1.146-2.767V2.345c0-.678-.552-1.234-1.234-1.234H10.989a3.897 3.897 0 0 0-2.767 1.145L3.963 6.514Zm-.192.192L2.256 8.22a3.944 3.944 0 0 0-1.145 2.768v10.664c0 .678.552 1.234 1.234 1.234h10.666a3.9 3.9 0 0 0 2.767-1.146l1.512-1.511H3.771V6.706Z"/></svg>
							</x-slot:mark>
						</x-kit-card>

						{{-- Ruled like the gear grid: each companion is its own cell on the grid's line color. --}}
						<div class="bg-pale-night-white dark:bg-pale-night-black md:col-span-12">
							<h3 class="text-pale-night-black/50 dark:text-pale-night-white/50 px-6 pt-6 pb-6 text-[13px] font-bold tracking-[0.2em] uppercase sm:px-8 sm:pt-8">AI Companions</h3>
							<div class="grid gap-px border-t border-zinc-200 bg-zinc-200 sm:grid-cols-2 lg:grid-cols-4 dark:border-frame dark:bg-frame">
								<a href="https://cursor.com" target="_blank" rel="noopener" class="bg-pale-night-white dark:bg-pale-night-black hover-cell-tint flex flex-col gap-8 p-6 transition-colors sm:p-8">
									<div class="flex h-10 items-center" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="text-pale-night-black dark:text-pale-night-white size-10"><path d="M11.503.131 1.891 5.678a.84.84 0 0 0-.42.726v11.188c0 .3.162.575.42.724l9.609 5.55a1 1 0 0 0 .998 0l9.61-5.55a.84.84 0 0 0 .42-.724V6.404a.84.84 0 0 0-.42-.726L12.497.131a1.01 1.01 0 0 0-.996 0M2.657 6.338h18.55c.263 0 .43.287.297.515L12.23 22.918c-.062.107-.229.064-.229-.06V12.335a.59.59 0 0 0-.295-.51l-9.11-5.257c-.109-.063-.064-.23.061-.23"/></svg></div>
									<div>
										<h4 class="text-pale-night-black dark:text-pale-night-white text-base font-semibold">Cursor</h4>
										<p class="text-pale-night-black/60 dark:text-pale-night-white/60 mt-1 text-sm leading-6">For quick multi-file changes when I want AI right in the editor.</p>
									</div>
								</a>
								<a href="https://claude.com/claude-code" target="_blank" rel="noopener" class="bg-pale-night-white dark:bg-pale-night-black hover-cell-tint flex flex-col gap-8 p-6 transition-colors sm:p-8">
									<div class="flex h-10 items-center" aria-hidden="true"><img src="/images/kit/claude.svg" alt="" class="size-10"/></div>
									<div>
										<h4 class="text-pale-night-black dark:text-pale-night-white text-base font-semibold">Claude</h4>
										<p class="text-pale-night-black/60 dark:text-pale-night-white/60 mt-1 text-sm leading-6">Claude Code in my terminal, from refactors to copy edits.</p>
									</div>
								</a>
								<a href="https://paraframe.app" target="_blank" rel="noopener" class="bg-pale-night-white dark:bg-pale-night-black hover-cell-tint flex flex-col gap-8 p-6 transition-colors sm:p-8">
									<div class="flex h-10 items-center" aria-hidden="true"><img src="/images/kit/paraframe.svg" alt="" class="size-10"/></div>
									<div>
										<h4 class="text-pale-night-black dark:text-pale-night-white text-base font-semibold">Paraframe</h4>
										<p class="text-pale-night-black/60 dark:text-pale-night-white/60 mt-1 text-sm leading-6">Design frames I can hand straight to Claude to build.</p>
									</div>
								</a>
								<a href="https://junie.jetbrains.com" target="_blank" rel="noopener" class="bg-pale-night-white dark:bg-pale-night-black hover-cell-tint flex flex-col gap-8 p-6 transition-colors sm:p-8">
									<div class="flex h-10 items-center" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48" fill="none" class="size-10">
									<path fill="#48E054" d="M48 16.0127v2.667C48 37.3462 39.9968 47.9999 18.668 48H16V32h2.668c9.3303-.0001 13.3388-3.9935 13.3388-13.333L32 16.0127h16Z"/>
									<path fill="#48E054" d="M16 32H0V16l16 .0127V32Z"/>
									<path fill="#48E054" d="M32 16.0127H16V0h16v16.0127Z"/>
								</svg></div>
									<div>
										<h4 class="text-pale-night-black dark:text-pale-night-white text-base font-semibold">Junie</h4>
										<p class="text-pale-night-black/60 dark:text-pale-night-white/60 mt-1 text-sm leading-6">Extra model access, handy for a second opinion on a tricky change.</p>
									</div>
								</a>
							</div>
						</div>

						<x-kit-card href="https://ghostty.org/" name="Ghostty" line="My terminal, fast enough that I forget it's there.">
							<x-slot:mark>
								<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 27 32" fill="none" class="h-10 w-auto">
									<path d="M20.3955 32C19.1436 32 17.9152 31.6249 16.879 30.9333C15.8428 31.6249 14.6121 32 13.3625 32C12.113 32 10.8822 31.6249 9.84606 30.9333C8.8169 31.6249 7.62598 31.9906 6.37177 32H6.33426C4.63228 32 3.0358 31.3225 1.83316 30.0941C0.64928 28.8844 -0.00244141 27.2926 -0.00244141 25.6117V13.3626C-9.70841e-05 5.99443 5.99433 0 13.3625 0C20.7307 0 26.7252 5.99443 26.7252 13.3626V25.6164C26.7252 29.0086 24.0995 31.8078 20.7472 31.9906C20.6299 31.9977 20.5127 32 20.3955 32Z" fill="#3551F3"/>
									<path d="M20.3955 30.5934C19.2773 30.5934 18.1848 30.209 17.3151 29.5104C17.165 29.3884 17.0033 29.365 16.8954 29.365C16.7243 29.365 16.5508 29.426 16.4078 29.5408C15.5451 30.2207 14.4644 30.5958 13.3625 30.5958C12.2607 30.5958 11.18 30.2207 10.3173 29.5408C10.1789 29.4306 10.0148 29.3744 9.84605 29.3744C9.67726 29.3744 9.51316 29.433 9.37485 29.5408C8.50979 30.223 7.46891 30.5864 6.36474 30.5958H6.33192C5.01675 30.5958 3.7766 30.0706 2.84122 29.1142C1.91756 28.1694 1.40649 26.9269 1.40649 25.6164V13.3673C1.40649 6.77043 6.7703 1.40662 13.3625 1.40662C19.9548 1.40662 25.3186 6.77043 25.3186 13.3627V25.6164C25.3186 28.2608 23.2767 30.4434 20.6698 30.5864C20.5784 30.5911 20.4869 30.5934 20.3955 30.5934Z" fill="black"/>
									<path d="M23.9119 13.3627V25.6165C23.9119 27.4919 22.4654 29.079 20.5923 29.1822C19.6827 29.2314 18.8435 28.936 18.1941 28.4132C17.4158 27.7873 16.321 27.8154 15.5356 28.4343C14.9378 28.9055 14.183 29.1869 13.3601 29.1869C12.5372 29.1869 11.7847 28.9055 11.1869 28.4343C10.3922 27.8084 9.29738 27.8084 8.50266 28.4343C7.90954 28.9009 7.16405 29.1822 6.35291 29.1869C4.40478 29.2009 2.81299 27.5599 2.81299 25.6118V13.3627C2.81299 7.53704 7.5368 2.81323 13.3624 2.81323C19.1881 2.81323 23.9119 7.53704 23.9119 13.3627Z" fill="white"/>
									<path d="M11.2808 12.4366L7.3494 10.1673C6.83833 9.87192 6.18192 10.0477 5.88654 10.5588C5.59115 11.0699 5.76698 11.7263 6.27804 12.0217L8.60361 13.365L6.27804 14.7083C5.76698 15.0036 5.59115 15.6577 5.88654 16.1711C6.18192 16.6822 6.83599 16.858 7.3494 16.5626L11.2808 14.2933C11.9935 13.8807 11.9935 12.8516 11.2808 12.4389V12.4366Z" fill="black"/>
									<path d="M20.1822 12.2913H15.0176C14.4269 12.2913 13.9463 12.7695 13.9463 13.3626C13.9463 13.9557 14.4245 14.434 15.0176 14.434H20.1822C20.773 14.434 21.2535 13.9557 21.2535 13.3626C21.2535 12.7695 20.7753 12.2913 20.1822 12.2913Z" fill="black"/>
								</svg>
							</x-slot:mark>
						</x-kit-card>

						<x-kit-card href="https://typeof.net/Iosevka/" name="Iosevka" name-class="font-brand" line="The monospace face in my editor, my terminal, and this site.">
							<x-slot:mark><span class="font-brand text-cyan-700 dark:text-pale-night-teal text-4xl leading-none">Aa</span></x-slot:mark>
						</x-kit-card>

						<x-kit-card href="https://httpie.io/" name="HTTPie" line="How I explore and test APIs while I'm building them.">
							<x-slot:mark>
								<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 395 470" fill="currentColor" class="text-pale-night-black dark:text-pale-night-white h-9 w-auto">
									<path d="M1322.19 73.91a36.56 36.56 0 0 1 36.56-36.29h3.41a36.56 36.56 0 0 1 36.56 36.83 36.56 36.56 0 0 1-36.56 36.29h-3.41a36.56 36.56 0 0 1-36.56-36.83Zm6.16 276.93V142.35a7.94 7.94 0 0 1 8-7.94h48.32a7.93 7.93 0 0 1 7.94 7.94v208.49a7.94 7.94 0 0 1-7.94 7.94h-48.37a8 8 0 0 1-7.95-7.94ZM1635.31 233.34c0-61.06-33.28-105.09-101.71-105.09-72.17 0-114.82 45.45-114.82 123.08 0 74.79 46.86 113.6 113.89 113.6 56.83 0 85.93-27.17 98.33-63.86a8 8 0 0 0-5.34-10.28l-40.32-11.39a8 8 0 0 0-9.54 4.73c-5.77 14.37-16.57 25.42-42.2 25.42-29.32 0-46.06-13.62-50.74-44.29a7.17 7.17 0 0 0 .81.08h143.7a8 8 0 0 0 7.94-7.94v-24.06Zm-103.58-51.6c28.59 0 43.12 15.15 45 45H1483c4.21-31.74 20.61-45 48.73-45ZM581.91 358.75h-48.35a7.93 7.93 0 0 1-7.94-7.94V76.39a7.93 7.93 0 0 1 7.94-7.94h48.35a7.93 7.93 0 0 1 7.94 7.94v84.66a6 6 0 0 0 11.22 2.77c13.45-25.56 34.68-35.33 60.42-35.69 38.66-.55 70 31.45 70 70.12v152.56a7.94 7.94 0 0 1-7.94 7.94h-47.92a7.94 7.94 0 0 1-7.94-7.94V227.1c0-23.21-10.32-40.73-37-40.73-25.79 0-40.8 15.15-40.8 40.73v123.71a7.93 7.93 0 0 1-7.98 7.94ZM1052.84 306.12a7.94 7.94 0 0 0-9.77-6.78c-6.47 1.55-13.73 3.05-20.35 3.05-19.23 0-25.79-8.52-25.79-26.52v-87.61h50.67a7.94 7.94 0 0 0 7.94-7.94v-38.1a8 8 0 0 0-7.94-7.95h-50.67V85.86a7.94 7.94 0 0 0-7.93-7.94h-47.9a7.93 7.93 0 0 0-7.94 7.94v48.41h-90.49V85.86a7.94 7.94 0 0 0-7.94-7.94h-47.89a7.93 7.93 0 0 0-7.94 7.94v48.41h-17.85a7.94 7.94 0 0 0-7.94 7.95v38.1a7.93 7.93 0 0 0 7.94 7.94h17.85v99.93c0 42.62 21.57 77.19 73.15 77.19 21.16 0 32.43-2.5 46.08-6.56a8 8 0 0 0 5.65-8.56l-5.2-44.14a7.94 7.94 0 0 0-9.77-6.78c-6.47 1.55-13.73 3.05-20.35 3.05-19.23 0-25.79-8.52-25.79-26.52v-87.61h90.49v99.93c0 42.62 21.57 77.19 73.14 77.19 21.17 0 32.44-2.5 46.09-6.56a8 8 0 0 0 5.65-8.56ZM1219.14 365.27c-28.49 0-49.51-10.92-62.87-35.86a6 6 0 0 0-11.19 2.84v82.83a7.93 7.93 0 0 1-7.94 7.94h-48.32a7.93 7.93 0 0 1-8-7.94V142.21a8 8 0 0 1 8-7.94h48.32a7.94 7.94 0 0 1 7.94 7.94v18.95c0 6.13 8.21 8.3 11.15 2.92 13.74-25.16 35.63-36 64.31-36 53.43 0 81.08 44 81.08 116.92 0 75.78-28.62 120.27-82.48 120.27Zm19.21-119.76c0-37.39-14.06-59.17-46.4-59.17-29.53 0-46.87 20.35-46.87 57.28v4.26c0 36.45 17.34 59.17 46.87 59.17 31.87 0 46.4-22.72 46.4-61.54ZM394.41 102.12C394 45.31 346.61 0 289.8 0H104.69C48.31 0 1.09 44.6 0 101a103.07 103.07 0 0 0 103 104.92h82.7a6 6 0 0 1 2.39 11.42L61.31 272.91A103.09 103.09 0 0 0 0 367.83C.43 424.65 47.79 470 104.62 470H148c57.23 0 104.88-45.9 104.79-103.13a103.1 103.1 0 0 0-64.49-95.31 5.94 5.94 0 0 1-.1-10.94l145-63.58a103.08 103.08 0 0 0 61.21-94.92Z"/>
								</svg>
							</x-slot:mark>
						</x-kit-card>

						<x-kit-card href="https://www.apple.com/airpods-max/" name="AirPods Max" line="In Midnight, for heads-down focus and team calls.">
							<x-slot:mark><flux:icon.headphones stroke-width="1.5" class="text-pale-night-black/70 dark:text-pale-night-white/75 size-10"/></x-slot:mark>
						</x-kit-card>

						<x-kit-card href="https://www.lg.com/us/monitors/lg-27md5kl-b-5k-uhd-led-monitor" name="LG 5K UltraFine" line="27 inches of 5K, with the MacBook up on a Twelve South Curve Flex.">
							<x-slot:mark><flux:icon.computer-desktop class="text-pale-night-black/70 dark:text-pale-night-white/75 size-10"/></x-slot:mark>
						</x-kit-card>

						<x-kit-card href="https://www.apple.com/shop/product/mxk83ll/a/magic-keyboard-with-touch-id-and-numeric-keypad-for-mac-models-with-apple-silicon-usb-c-us-english-black-keys" name="Magic Keyboard" line="The black Touch ID model, numeric keypad included.">
							<x-slot:mark><flux:icon.finger-print class="text-pale-night-black/70 dark:text-pale-night-white/75 size-10"/></x-slot:mark>
						</x-kit-card>

						<x-kit-card name="Bear & Obsidian" line="Where notes, specs, and half-finished ideas live.">
							<x-slot:mark>
								<a href="https://bear.app/" target="_blank" rel="noopener" class="transition-transform hover:scale-110"><img src="/images/kit/bear-icon.webp" alt="Bear" class="size-10"/></a>
								<a href="https://obsidian.md/" target="_blank" rel="noopener" class="transition-transform hover:scale-110"><img src="https://cdn.simpleicons.org/obsidian/c792ea" alt="Obsidian" class="size-9"/></a>
							</x-slot:mark>
						</x-kit-card>

						<x-kit-card href="https://www.adobe.com/creativecloud.html" name="Creative Stack" line="Adobe CC and Apple Creator Studio for design work.">
							<x-slot:mark>
								<img src="/images/kit/creative-cloud-64.svg" alt="" class="size-10"/>
								<img src="/images/kit/creator-studio.webp" alt="" class="size-10"/>
							</x-slot:mark>
						</x-kit-card>

						<x-kit-card href="https://paktbags.com/products/everyday-22l-backpack" name="Pakt Everyday 22L" line="The discontinued natural-color one, still carrying everything.">
							<x-slot:mark>
								<img src="/images/kit/pakt-white.png" alt="" class="hidden h-auto w-12 dark:block"/>
								<img src="/images/kit/packt-black.webp" alt="" class="block h-auto w-12 dark:hidden"/>
							</x-slot:mark>
						</x-kit-card>
					</x-bento-grid>

					</x-gsap-wrapper>
				</section>

			</div>

			<x-frame-rule/>

			{{-- Ship It closer, the last beat before the footer --}}
			<x-ship-it-finale/>

			{{-- Example of Video Component --}}
			{{-- <x-video-component src="/videos/scroll-bg.mp4">
				<flux:heading level="2" size="xl" class="typing-animation text-pale-night-white">Scroll to Control Time</flux:heading>
			</x-video-component> --}}


		</div>
	</x-content>

	<x-footer/>
</main>

	@if(Auth::guard('signee')->check() || (request()->has('guestbook') && (request()->has('user_id') || request()->has('alt_id'))))
		@php
			$signeeUser = Auth::guard('signee')->user();
			$resolvedUserId = $signeeUser?->alt_id ?? $signeeUser?->id ?? request()->query('alt_id') ?? request()->query('user_id');
		@endphp
		@if($resolvedUserId)
			<x-modal name="guestbook-modal" title="Sign the Guestbook" :show="request()->has('guestbook') && (request()->has('user_id') || request()->has('alt_id'))" :show-close="false">
				<livewire:guestbook-form :user-id="(string) $resolvedUserId" />
			</x-modal>
		@endif
	@endif

	<flux:modal 
		name="privacy-modal" 
		variant="filled" 
		class="max-w-xl"
		x-on:modal-show="window.lenis?.stop()"
		x-on:modal-close="window.lenis?.start(); setTimeout(() => { window.ScrollTrigger?.refresh(); window.dispatchEvent(new Event('resize')); }, 200)"
		x-on:close="window.lenis?.start(); setTimeout(() => { window.ScrollTrigger?.refresh(); window.dispatchEvent(new Event('resize')); }, 200)"
	>
		<div class="space-y-6" data-lenis-prevent>
			<div>
				<flux:heading size="lg">Privacy Policy</flux:heading>
				<flux:subheading>How I handle your location and profile data.</flux:subheading>
			</div>
	
			<div class="space-y-4 text-zinc-600 dark:text-zinc-400 text-sm leading-relaxed">
				<p>
					This guestbook is meant to be lightweight and transparent. When you visit the site, I look up an approximate location from your IP address to place a pin on the map.
				</p>
	
				<div class="space-y-2">
					<h4 class="font-bold text-pale-night-black dark:text-pale-night-white">What I Collect</h4>
					<ul class="list-disc list-inside space-y-1 ml-2">
						<li>Approximate city, state, and country.</li>
						<li>General geographic coordinates (latitude and longitude).</li>
						<li>Your name and profile info, if shared by your sign-in provider.</li>
						<li>Your message, if you choose to sign the guestbook.</li>
					</ul>
				</div>
	
				<div class="space-y-2">
					<h4 class="font-bold text-pale-night-black dark:text-pale-night-white">How It's Used</h4>
					<p>
						Even if your sign-in provider shares your full name, I <span class="text-pale-night-blue font-bold italic">never</span> display it publicly. Pins show your first name and last initial (e.g., John D.), a single name if that's all you share, or "Anonymous" if no name is provided.
					</p>
					<p>
						Your data will <span class="text-pale-night-blue font-bold italic">never</span> be shared, sold, or used for anything outside this site. It's only here to map recent visitors and let people say hello.
					</p>
				</div>
	
				<p>
					By signing the guestbook, you agree to have your public message and approximate location shown on the map. You can mark your message private at any time to keep it off the map, and only I'll see it.
				</p>
	
				<p class="text-xs italic">
					Built as a small Laravel and MapKit demo. Thanks for being part of it.
				</p>
			</div>
	
			<div class="flex flex-col sm:flex-row sm:justify-end mt-8">
				<flux:modal.close>
					<x-button class="bg-pale-night-blue hover:bg-pale-night-blue/80 text-pale-night-black ring-pale-night-black/10 dark:ring-white/20 w-full sm:w-auto">
						I Understand
					</x-button>
				</flux:modal.close>
			</div>
		</div>
	</flux:modal>

{{-- Flux's own tag is parser-blocking. Defer it. Livewire's tag is deferred in AppServiceProvider. --}}
{!! str_replace('<script ', '<script defer ', app('flux')->scripts()) !!}
@stack('scripts')

</body>
</html>
