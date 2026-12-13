# bhamm.dev: Site Copy Inventory

<!--
How this file is laid out (for humans and AI reviewers)
- One page site: everything lives at "/". Sections below follow the order a visitor sees them.
- Every string carries its source as `path:line`, so an edit can be applied back to the code.
- "Kind" says what the string is: visible text, heading, button, link, label, aria-label (screen readers only),
  alt (image alt text), meta (SEO and social tags), or js (set at runtime by JavaScript).
- "Shown when" covers conditional copy: signed-in state, feature flags, screen size, animations.
- `{{ ... }}` is a value filled in at render time.
- The last sections cover AI-facing copy (llms.txt), copy that is never shown, and review notes.
- Snapshot taken 2026-12-12 from branch cursor/a11y-contrast-cleanup-fba3, after the copy release pass. Line numbers are approximate.
-->

## 0. Page metadata (head)

Source: `resources/views/welcome.blade.php:23-58`, `resources/views/partials/head.blade.php`

| Field | Copy |
|---|---|
| `<title>`, og:title, twitter:title | Brandon Hamm \| Senior Product Engineer |
| meta description, og:description, twitter:description, JSON-LD description | Brandon Hamm is a Senior Product Engineer building enterprise Laravel platforms: APIs, queues, observability, and the interfaces that tie them together. |
| meta author | Brandon Hamm |
| og:site_name | bhamm.dev (from `config('app.name')`) |
| og:image:alt | Brandon Hamm, Senior Product Engineer |
| JSON-LD jobTitle | Senior Product Engineer |
| JSON-LD knowsAbout | Laravel, PHP, API design, Databases, Observability, DevOps, Frontend engineering |
| JSON-LD sameAs | https://github.com/blhamm, https://www.linkedin.com/in/blhamm/ |

## 1. Hero

Source: `resources/views/welcome.blade.php:83-108`, `resources/js/app.js:275-281`

| Kind | Copy | Source |
|---|---|---|
| Name (brackets are decorative) | [ Brandon Hamm ] | welcome.blade.php:84 |
| Title | Senior Product Engineer | welcome.blade.php:85 |
| H1, in the HTML | Hey, glad you're here. | welcome.blade.php:108 |

**Typewriter loop (js).** The H1 is retyped through these lines in order, then loops. Reduced motion shows only the first.

1. Hey, glad you're here.
2. I build things people rely on.
3. I'm a proud dad!
4. I love hiking and all dogs.
5. Thanks for stopping by!

Source: `resources/js/app.js:275-281`

## 2. Header / navigation

Source: `resources/views/components/header.blade.php`

| Kind | Copy | Source |
|---|---|---|
| Logo | bhamm.dev | header.blade.php:33 |
| Nav links (desktop and mobile, same labels) | Home · About · Expertise · Guestbook · Tool Kit | header.blade.php:38-42, 92-101 |
| aria-label (nav) | Primary / Mobile | header.blade.php:37, 91 |
| aria-label (button) | Toggle dark mode | header.blade.php:49 |
| aria-label (button) | Toggle menu | header.blade.php:60 |

## 3. About

Source: `resources/views/welcome.blade.php:129-165`

| Kind | Copy | Source |
|---|---|---|
| H2, typed in two lines | I design it, build it, / and keep it running. | :130-131 |
| Body | Building for the web since 2008. Today I lead and ship enterprise Laravel platforms: interfaces people enjoy, OAuth done right, queues that don't stall, and tests under everything. | :134-135 |
| Stat (value / label) | Enterprise / Platform scale | :140 |
| Stat | 0 → 1 / Idea to launch | :141 |
| Stat | End-to-end / Product ownership | :142 |
| Button (to #guestbook) | Say Hi | :153 |
| Link (to #kit) | See My Tool Kit | :157 |
| alt (portrait) | Brandon Hamm | :165 |

## 4. Expertise explorer

Source: `resources/views/components/expertise-explorer.blade.php` (data array at lines 7-127; chrome below that)

### 4a. Explorer chrome

| Kind | Copy | Shown when | Source |
|---|---|---|---|
| Heading (screen readers only) | Expertise | always | welcome.blade.php:179 |
| Counter | 7 areas (`{{ count }} areas`) | phones/tablets | :278 |
| Keyboard hint | ↑ ↓ to browse | desktop | :286 |
| aria-label (hint buttons) | Previous area / Next area | desktop | :280, 283 |
| Terminal prompt | ~/expertise $ ls areas/ | always | :292-294 |
| aria-label (tab list) | Expertise areas | always | :299 |
| List row separator | `// {{ summary }}` | always | :324 |
| Eyebrow | Currently Exploring | always | :340 |
| Body | > Go, Kubernetes, and Rust, plus **Laravel for Go**, Laravel's own Go framework. (link: https://pkg.go.dev/go.laravel.com) | always | :345 |
| Panel path bar | `~/expertise/{{ key }}` (e.g. ~/expertise/laravel) | always | :393 |
| Back button | cd .. | phones/tablets | :400, 455 |
| aria-label (back) | Back to all areas | phones/tablets | :453 |
| Pager buttons show area key | e.g. `‹ laravel` / `api ›` | phones/tablets | :448, 462 |
| aria-label (pager) | Previous area: {{ title }} / Next area: {{ title }} | phones/tablets | :444, 459 |
| Section label | Also in the toolbox | always | :426 |

### 4b. Areas

Each area has: list title, list summary, panel eyebrow, headline, description, four specs (title: body), tags.

#### laravel (`:9-24`)
- **List title:** Laravel & PHP
- **Summary:** Eloquent, queues & Pest
- **Eyebrow:** Since Laravel 3.2
- **Headline:** Over a decade deep in Laravel
- **Description:** Lean Eloquent models, high-throughput queues, and a clear sense of where the framework bends.
- **Specs:**
  - **Eloquent & Query Tuning:** Clean relationships, eager loading, and the right indexes keep pages fast as tables grow.
  - **Queues & Horizon:** Batched, retry-safe jobs that move millions of records a day without waking anyone up.
  - **Testing with Pest:** Feature tests on every endpoint let the team refactor and upgrade with confidence.
  - **Upgrades & Packages:** Apps upgraded from Laravel 5 to the latest without downtime, plus packages proven in production first.
- **Tags:** Livewire, Volt, Flux, Reverb, Tenancy

#### api (`:26-41`)
- **List title:** API & Backend System Design
- **Summary:** REST, OAuth2 & event-driven
- **Eyebrow:** Backend · APIs & Auth
- **Headline:** APIs teams can count on
- **Description:** OAuth2 flows, event-driven architecture, and backend services designed to grow gracefully under load.
- **Specs:**
  - **Self-Documenting REST:** Clean endpoints, semantic HTTP, and predictable responses that rarely send anyone hunting for docs.
  - **OAuth2 & Security:** PKCE for SPAs and client credentials for services: data stays locked down without painful onboarding.
  - **Async Workflows:** Heavy lifting moves to Redis-backed queues with smart retries, so nothing drops when traffic spikes.
  - **Pragmatic Architecture:** Knowing when to cache, how systems fail gracefully, and how to stay simple as they scale.
- **Tags:** REST, OAuth, Redis, Event-Driven, JSON:API, Webhooks

#### database (`:43-58`)
- **List title:** Databases & Data Layer
- **Summary:** PostgreSQL, MySQL & Redis
- **Eyebrow:** Data Layer · SQL & Redis
- **Headline:** Databases that behave under load
- **Description:** Relational modeling in PostgreSQL and low-latency Redis caching, built for query speed and data integrity.
- **Specs:**
  - **Relational Stores:** PostgreSQL, MySQL, and SQLite backed by strict ACID guarantees and clean constraints.
  - **Caching & In-Memory:** Redis for fast sessions, queues, rate limiting, and real-time state.
  - **Schemas That Scale:** Data models that evolve with the product instead of locking teams into early guesses.
  - **Query Profiling:** Indexes tuned for both reads and writes, catching slow queries before users ever feel them.
- **Tags:** PostgreSQL, MySQL, Redis, SQLite, Data Modeling, Optimization

#### observability (`:60-75`)
- **List title:** Observability & System Reliability
- **Summary:** Telemetry, logging & tracing
- **Eyebrow:** Reliability · SRE
- **Headline:** Catching issues before users do
- **Description:** Telemetry, structured logging, and distributed tracing that catch bottlenecks on a dashboard before they ever reach support.
- **Specs:**
  - **Metrics & Tracing:** Grafana dashboards and OTLP telemetry that follow requests across services.
  - **Alerts That Matter:** Paging on real user pain, like error rates and latency spikes, not noisy CPU warnings.
  - **Structured Logging:** Queryable, structured logs that turn production fires into two-minute root causes.
  - **Deploy-Aware Dashboards:** Releases annotated on every graph, tying each regression back to the deploy that caused it.
- **Tags:** Grafana, OTLP, Prometheus, Logging, Tracing

#### devops (`:77-92`)
- **List title:** Deployment & Infrastructure
- **Summary:** Zero-downtime, automated releases
- **Eyebrow:** Delivery · CI/CD & IaC
- **Headline:** Shipping without downtime
- **Description:** Automated deployments, containerized environments, and cloud infrastructure built for calm, predictable releases.
- **Specs:**
  - **Docker & CI/CD:** Multi-stage builds, artifact caching, and GitHub Actions that catch bugs before staging.
  - **Infrastructure as Code:** Ansible and Terraform keep dev and production in lockstep, with no drift.
  - **Zero-Downtime Releases:** Automated deploys that make shipping routine, safe, and completely boring.
  - **Cloud Environments:** Laravel Cloud by default; AWS and Google Cloud when it's mission-critical.
- **Tags:** Docker, AWS, GitHub Actions, Ansible, Terraform, CI/CD

#### engineering (`:94-109`)
- **List title:** Engineering Standards & Craft
- **Summary:** Tests, types & clean history
- **Eyebrow:** Craft · Every Codebase
- **Headline:** Code you enjoy coming back to
- **Description:** SOLID principles where they help, strict static analysis, and Pest or PHPUnit suites treated as core design tools.
- **Specs:**
  - **Testing as Design:** Pest and PHPUnit lock down behavior so anyone on the team can refactor fearlessly.
  - **Type Safety:** TypeScript and strict PHPStan catch contract mismatches long before code review.
  - **Pragmatic SOLID:** Principles applied where they help the code, not as ceremony.
  - **Clean History:** Commits that explain the "why" for the next engineer, paired with disciplined dependency hygiene.
- **Tags:** Testing, SOLID, PHPStan, TypeScript, Clean Code, Refactoring

#### frontend (`:111-126`)
- **List title:** Frontend Architecture & Design Systems
- **Summary:** Tailwind, Vue & React
- **Eyebrow:** Interfaces · Design to Code
- **Headline:** Bridging design and code
- **Description:** Turning Figma designs into crisp, accessible interfaces with Tailwind CSS and modern reactive components.
- **Specs:**
  - **Design Systems:** Reusable components, tokens, and accessible patterns that give teams real leverage.
  - **Vue, React & TypeScript:** Vue for clean SPAs, React when complexity demands it, and TypeScript across the board.
  - **Figma to Code:** Close collaboration with designers from early prototypes through the final browser details.
  - **Accessible & Responsive:** Semantic HTML, keyboard-friendly interactions, and modern CSS that holds up on every screen.
- **Tags:** Vue, React, TypeScript, Tailwind, Figma, GSAP

## 5. Brands marquee

Source: `resources/views/welcome.blade.php:199-213`

| Kind | Copy |
|---|---|
| Label | Brands I've Shipped For |
| Logos (alt text, in order) | American Express, Starbucks, Uber, Chase, United Airlines, Emirates, Marriott, Lufthansa, Air Canada, Singapore Airlines, Cathay Pacific |

## 6. Guestbook

Source: `resources/views/livewire/guestbook-map.blade.php`, `resources/js/guestbook-map.js`

### 6a. Header

| Kind | Copy | Shown when | Source |
|---|---|---|---|
| H2 | Say Hi, Stranger | signed out | map.blade.php:85 |
| H2 | Thanks, {{ first name }} | signed in | :83 |
| Body | Drop a pin and leave a note! I love seeing where everyone's stopping by from. It's a little Laravel demo too, so poke around. | signed out | :95-96 |
| Body | You're on the map! If you're into Laravel, product engineering, or anything else here, hit me up. I'm always happy to talk shop. | signed in | :90 |
| Body, appended | And if you dug the build, a star on the repo would make my day. | signed in with GitHub | :92 |
| Button (dropdown) | Sign the Guestbook | signed out | :125 |
| Menu items | Sign in with GitHub / Sign in with Google / Sign in with Apple | signed out, each behind a feature flag (`auth-github`, `auth-google`, `auth-apple`) | :134, 143, 152 |
| Button | Star on GitHub | signed in with GitHub | :110 |
| Button | Edit Message | signed in | :116 |
| Link | Privacy Policy | always | :165 |
| Button | Sign Out | signed in | :175 |

### 6b. Map

| Kind | Copy | Shown when | Source |
|---|---|---|---|
| Overlay pill | Explore the map | map not active | map.blade.php:206 |
| aria-label | Close map | map active | :213 |
| Legend toggle | Signee | flag `guestbook-signees` on | :232 |
| Legend toggle | Recent Visitor | always | :240 |
| Pin title (js) | Signee: their display name ("First L." or "Anonymous") · Visitor: "{{ city }}, {{ state }}", or **Global Visitor** with no city | on pin | guestbook-map.js:215 |
| Pin subtitle (js) | Signee: their message, or **Stopped by to say hi.** with none · Visitor: **Recently active on the site.** | on pin | guestbook-map.js:216 |

Display name rule: the full name is never shown. "Jane Q. Public" becomes "Jane P."; a single name stays as is; no name becomes "Anonymous". Source: `app/Models/Signee.php:124-139`.

### 6c. Sign the Guestbook modal

Source: `resources/views/welcome.blade.php:397`, `resources/views/livewire/guestbook-form.blade.php`

| Kind | Copy | Shown when | Source |
|---|---|---|---|
| Modal title | Sign the Guestbook | | welcome.blade.php:397 |
| Heading | Hey, {{ first name }}! | | form.blade.php:64 |
| Body | You'll show up in **{{ City, State }}**. Falls back to city, then the place id, then **your general area**. | | :66-72 |
| Field label | Name (optional) | sign-in shared no name | :81 |
| Placeholder | What should I call you? | sign-in shared no name | :82 |
| Help text | Your sign-in didn't share a name. Add one, or you'll show up as Anonymous. | sign-in shared no name | :83 |
| Field label | Message | | :89 |
| Placeholder | What's on your mind? | | :90 |
| Help text | Say hey, share a thought, whatever you like. | | :92 |
| Checkbox | Keep this message private | | :97 |
| Help text | Private notes are just for me and stay off the map. | | :98 |
| Button | Cancel | | :103 |
| Button | Star on GitHub | signed in with GitHub | :108 |
| Button | Post to Guestbook / Posting… (while saving) | | :112-113 |
| aria-label (modal close X) | Close | | components/modal.blade.php |

### 6d. Privacy Policy modal

Source: `resources/views/welcome.blade.php:413-455`

- **Heading:** Privacy Policy
- **Subheading:** How I handle your location and profile data.
- **Intro:** This guestbook is meant to be lightweight and transparent. When you visit the site, I look up an approximate location from your IP address to place a pin on the map.
- **H4: What I Collect**
  - Approximate city, state, and country.
  - General geographic coordinates (latitude and longitude).
  - Your name and profile info, if shared by your sign-in provider.
  - Your message, if you choose to sign the guestbook.
- **H4: How It's Used**
  - Even if your sign-in provider shares your full name, I *never* display it publicly. Pins show your first name and last initial (e.g., John D.), a single name if that's all you share, or "Anonymous" if no name is provided.
  - Your data will *never* be shared, sold, or used for anything outside this site. It's only here to map recent visitors and let people say hello.
- **Paragraph:** By signing the guestbook, you agree to have your public message and approximate location shown on the map. You can mark your message private at any time to keep it off the map, and only I'll see it.
- **Fine print (italic):** Built as a small Laravel and MapKit demo. Thanks for being part of it.
- **Button:** I Understand

## 7. My Tool Kit

Source: `resources/views/welcome.blade.php:240-366`

- **H2 (typed):** My Tool Kit

### Featured card
- **Eyebrow:** Daily Driver
- **Title:** 14" MacBook Pro M5
- **Body:** Space Black, running the macOS 27 developer beta.

### Cards (name: line)
| Name | Line | Link | Source |
|---|---|---|---|
| Zed | Fast becoming my daily editor. Nothing else feels this quick. | zed.dev | :260 |
| JetBrains | PhpStorm and a few sibling IDEs, all in Material Pale Night. | jetbrains.com | :266 |
| Ghostty | My terminal, fast enough that I forget it's there. | ghostty.org | :311 |
| Iosevka | The monospace face in my editor, my terminal, and this site. | typeof.net/Iosevka | :323 |
| HTTPie | How I explore and test APIs while I'm building them. | httpie.io | :327 |
| Bear & Obsidian | Where notes, specs, and half-finished ideas live. (icon alts: Bear, Obsidian) | bear.app, obsidian.md | tool-kit.blade.php |
| Creative Stack | Adobe CC and Apple Creator Studio for design work. | adobe.com | tool-kit.blade.php |
| Pakt Everyday 22L | The discontinued natural-color one, still carrying everything. | paktbags.com | tool-kit.blade.php |
| AirPods Max | In Midnight, for heads-down focus and team calls. | apple.com | tool-kit.blade.php |
| LG 5K UltraFine | 27 inches of 5K, with the MacBook up on a Twelve South Curve Flex. | lg.com | tool-kit.blade.php |
| Magic Keyboard | The black Touch ID model, numeric keypad included. | apple.com | tool-kit.blade.php |

Three cards per row, in that order: Ghostty / Iosevka / HTTPie, then Bear & Obsidian / Creative Stack / Pakt Everyday 22L, then the peripherals.

### AI row
No separate label. Four tiles: Cursor, Claude, Paraframe, Junie.

| Name | Line | Link |
|---|---|---|
| Cursor | For quick multi-file changes when I want AI right in the editor. | cursor.com |
| Claude | Claude Code in my terminal, from refactors to copy edits. | claude.com/claude-code |
| Paraframe | Design frames I can hand straight to Claude to build. | paraframe.app |
| Junie | Extra model access, handy for a second opinion on a tricky change. | junie.jetbrains.com |

### Cloud row
Directly under the AI row, same four-across grid, no label.

| Name | Line | Link |
|---|---|---|
| Laravel Cloud | My go-to for shipping most things. | cloud.laravel.com |
| AWS | For mission-critical services and control planes. | aws.amazon.com |
| Google Cloud | Same job as AWS, when the stack lives there. | cloud.google.com |
| Linux | Baseline DevOps: servers, shells, and what's under them. | kernel.org |

The Linux mark is Tux. DigitalOcean, Azure, Laravel Forge, and the Apple Developer Program stay in `llms.txt`, `llms-full.txt`, and JSON-LD, not on a tile.

## 8. Ship It finale (deploy terminal)

Source: `resources/views/components/ship-it-finale.blade.php`, animated by `resources/js/ship-it.js`. The whole terminal is `aria-hidden`; screen readers get only the heading.

| Kind | Copy | Source |
|---|---|---|
| Heading (screen readers only) | Ship It! | :186 |
| Window title | bhamm.dev · zsh | :193 |
| Command (typed by js) | ~/bhamm.dev $ cloud deploy bhamm-dev production | :198-200 |
| Steps (label / meta) | Building image / php 8.5 · 38s | :166 |
| | composer install --no-dev / 6.2s | :167 |
| | npm run build / vite · 4.1s | :168 |
| | php artisan migrate --force / 3 migrations | :169 |
| | Switching traffic / zero downtime | :170 |
| Status line | **LIVE** bhamm.dev deployed to production · 52s | :212-214 |
| Final prompt | ~/bhamm.dev $ ▌ | :217-219 |

Step icons cycle a braille spinner (⠋⠙⠹⠸⠼⠴⠦⠧⠇⠏) then become ✓ (`ship-it.js:19, 63`).

## 9. Footer

Source: `resources/views/components/footer.blade.php`

| Kind | Copy | Source |
|---|---|---|
| Elephant speech bubble (animated in by js) | ship it! | :7 |
| Social links (screen-reader names) | GitHub · LinkedIn · dev/null | :28, 32, 36 |
| Copyright | © {{ current year }} Brandon Hamm | :45 |
| Hosting credit | Proudly hosted on [Laravel Cloud logo] (alt: Laravel Cloud) | :45 |

## 10. AI-facing copy

These are served as markdown to AI crawlers. `/` returns `llms-full.txt` when the User-Agent is GPTBot, ClaudeBot or PerplexityBot, or the Accept header includes `text/markdown` (`app/Http/Middleware/HandleAiBots.php`). The page also links `/llms.txt` via `<link rel="help">`.

### 10a. `public/llms.txt` (verbatim)

```markdown
# Brandon Hamm

> Senior Product Engineer building enterprise Laravel platforms: APIs, data layers, observability, and the interfaces that tie them together.

## About
- Site: https://bhamm.dev
- Experience: Building for the web since 2008; working with Laravel since v3.2.
- Focus: Enterprise platform development, 0 → 1 product delivery, and end-to-end ownership from design collaboration through production operations.
- Philosophy: Pragmatic, product-driven engineering. Architecture and tooling follow user needs, scale, and maintainability, never dogma.

## Page Sections
- [About](https://bhamm.dev/#about): Background, product ownership, and focus areas.
- [Expertise](https://bhamm.dev/#expertise): Laravel & PHP, API & Backend System Design, Databases & Data Layer, Observability & System Reliability, Deployment & Infrastructure, Engineering Standards & Craft, and Frontend Architecture & Design Systems.
- [Guestbook](https://bhamm.dev/#guestbook): Interactive MapKit and GeoIP Laravel demo where visitors can drop a pin and leave a note.
- [Tool Kit](https://bhamm.dev/#kit): Daily hardware, editors, terminal tools, AI workflow (Cursor, Claude Code, Paraframe, Junie), and cloud (Laravel Cloud by default, AWS and Google Cloud for mission-critical services and control planes, Linux as baseline DevOps).

## Full Context
- [Full Site Context (Markdown)](https://bhamm.dev/llms-full.txt): Complete overview of Brandon Hamm's expertise, engineering standards, brands shipped for, and links.
```

### 10b. `public/llms-full.txt` (verbatim)

```markdown
# Brandon Hamm: Senior Product Engineer

> Senior Product Engineer building enterprise Laravel platforms: clean interfaces, resilient APIs, healthy queues, observability, and calm production operations.

## Overview
Brandon Hamm has been building for the web since 2008 and working with Laravel since v3.2. He leads and ships enterprise web platforms end to end, bridging product design, backend architecture, data modeling, CI/CD, and production reliability.

Brands shipped for include American Express, Starbucks, Uber, Chase, United Airlines, Emirates, Marriott, Lufthansa, Air Canada, Singapore Airlines, and Cathay Pacific.

## Engineering Approach
- **Product Ownership:** Comfortable taking ideas from 0 → 1 and staying around to operate them in production. Technical decisions prioritize user experience, team velocity, and long-term maintainability.
- **Pragmatic Tool Selection:** Stack choices fit the problem and the team rather than personal dogma. bhamm.dev runs on Laravel, Livewire Volt, Flux UI, Tailwind CSS, GSAP, and Laravel Cloud; other projects use Vue, React, TypeScript, or whatever best serves the product.
- **Team-First Craft:** Automated tests (Pest, PHPUnit), strict static analysis (PHPStan, TypeScript), clear commit history, and actionable alerts, so any teammate can ship and refactor with confidence.

## Expertise Areas
1. **Laravel & PHP (`#expertise/laravel`):** Eloquent query tuning, high-throughput queues with Horizon, Pest feature testing, zero-downtime upgrades from Laravel 5 to the latest release, and package development. Also uses Livewire, Volt, Flux, Reverb, and multi-tenancy.
2. **API & Backend System Design (`#expertise/api`):** Self-documenting REST and JSON:API, OAuth2 (PKCE and client credentials), Redis-backed async workflows, webhooks, and event-driven architecture.
3. **Databases & Data Layer (`#expertise/database`):** PostgreSQL, MySQL, and SQLite relational modeling, Redis caching and queues, schema evolution, and query profiling.
4. **Observability & System Reliability (`#expertise/observability`):** Grafana, OpenTelemetry (OTLP), Prometheus, structured queryable logging, deploy-annotated dashboards, and user-impact alerting.
5. **Deployment & Infrastructure (`#expertise/devops`):** Docker multi-stage builds, GitHub Actions CI/CD, Ansible, Terraform, containerized services on AWS, and zero-downtime releases.
6. **Engineering Standards & Craft (`#expertise/engineering`):** Testing as design, strict PHPStan and TypeScript type safety, pragmatic SOLID principles, readable git history, and dependency hygiene.
7. **Frontend Architecture & Design Systems (`#expertise/frontend`):** Design systems and tokens, Vue, React, TypeScript, Tailwind CSS, Figma-to-code collaboration, GSAP, and accessible, responsive layouts.

Currently exploring Go, Kubernetes, Rust, and Laravel for Go.

## Site Overview (bhamm.dev)
- **Hero & About (`#hero`, `#about`):** Intro terminal and an overview of end-to-end product ownership and experience since 2008.
- **Expertise Explorer (`#expertise`):** Interactive terminal-style explorer covering all seven technical areas.
- **Brands Marquee:** Selected global brands shipped for.
- **Interactive Guestbook (`#guestbook`):** Live Laravel, GeoIP, and MapKit demo with GitHub, Google, and Apple sign-in and optional private messages.
- **Tool Kit (`#kit`):** Daily setup including a 14" MacBook Pro M5, Zed, JetBrains/PhpStorm, Ghostty, Iosevka, HTTPie, Bear, Obsidian, and AI tools (Cursor, Claude Code, Paraframe, Junie). Cloud is its own row: Laravel Cloud for shipping, AWS and Google Cloud for mission-critical services and control planes, and Linux as baseline DevOps. Also DigitalOcean, some Azure, Laravel Forge, and the Apple Developer Program.
- **Ship It Finale:** Scroll-driven Laravel Cloud deploy terminal closing out the page.

## Links
- Website: https://bhamm.dev
- GitHub: https://github.com/blhamm
- LinkedIn: https://www.linkedin.com/in/blhamm/
- dev/null: https://dev-null.sh/@blhamm

Social profiles are linked from the site footer.
```

## 11. Copy in the code that visitors never see

| Copy | Where | Why it's hidden |
|---|---|---|
| Thank you for signing the guestbook! | guestbook-form.blade.php:58 (flash `status`) | No view reads `session('status')` |
| Sign-in with {{ provider }} isn't available right now. | SocialiteController.php:21 (flash `error`) | No view reads `session('error')` |
| Sign-in didn't go through. Please try again. | SocialiteController.php:40 (flash `error`) | Same |
| Saved. | components/action-message.blade.php | Default text; component not used on the page |
| Dashboard, Search, Repository, Documentation, Platform, Settings, Log Out | components/layouts/app/header.blade.php | Starter-kit layout; its `dashboard` route doesn't exist |
| Commented-out "Scroll to Control Time" video heading | welcome.blade.php:381 | In a Blade comment |
| Console messages (MapKit errors, FPS, "Locking page", `[motion]` tier) | resources/js/*.js | Developer console only |

## 12. Still open

1. **Flash messages aren't rendered.** The guestbook "thank you" and the two sign-in errors (section 11) are written but no view shows them, so a failed sign-in gets no feedback on screen.
2. **The MacBook card says "macOS 27 developer beta".** Drop "developer beta" once it ships, unless you stay on betas.
3. **Legend "Signee"** next to "Recent Visitor" was left as is.
