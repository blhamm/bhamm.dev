<?php

/**
 * The areas in the expertise explorer: one row each in the terminal list, one detail panel
 * each, and one animated drawing each in resources/views/components/expertise/{key}.blade.php.
 * accentColor drives the marker beside the selected row; accentClass colors the eyebrow.
 */
return [

    'areas' => [
        [
            'key' => 'laravel',
            'title' => 'Laravel & PHP',
            'summary' => 'Eloquent, queues & Pest',
            'eyebrow' => 'Since Laravel 3.2',
            'headline' => 'Over a decade deep in Laravel',
            'description' => 'Lean Eloquent models, high-throughput queues, and a clear sense of where the framework bends.',
            'specs' => [
                ['title' => 'Eloquent & Query Tuning', 'body' => 'Clean relationships, eager loading, and the right indexes keep pages fast as tables grow.'],
                ['title' => 'Queues & Horizon', 'body' => 'Batched, retry-safe jobs that move millions of records a day without waking anyone up.'],
                ['title' => 'Testing with Pest', 'body' => 'Feature tests on every endpoint let the team refactor and upgrade with confidence.'],
                ['title' => 'Upgrades & Packages', 'body' => 'Apps upgraded from Laravel 5 to the latest without downtime, plus packages proven in production first.'],
            ],
            'tags' => ['Livewire', 'Volt', 'Flux', 'Reverb', 'Tenancy'],
            'accentClass' => 'text-ink-orange dark:text-orange-on-dark',
            'accentColor' => 'var(--color-blh-orange)',
        ],
        [
            'key' => 'api',
            'title' => 'API & Backend System Design',
            'summary' => 'REST, OAuth2 & event-driven',
            'eyebrow' => 'Backend · APIs & Auth',
            'headline' => 'APIs teams can count on',
            'description' => 'OAuth2 flows, event-driven architecture, and backend services designed to grow gracefully under load.',
            'specs' => [
                ['title' => 'Self-Documenting REST', 'body' => 'Clean endpoints, semantic HTTP, and predictable responses that rarely send anyone hunting for docs.'],
                ['title' => 'OAuth2 & Security', 'body' => 'PKCE for SPAs and client credentials for services: data stays locked down without painful onboarding.'],
                ['title' => 'Async Workflows', 'body' => 'Heavy lifting moves to Redis-backed queues with smart retries, so nothing drops when traffic spikes.'],
                ['title' => 'Pragmatic Architecture', 'body' => 'Knowing when to cache, how systems fail gracefully, and how to stay simple as they scale.'],
            ],
            'tags' => ['REST', 'OAuth', 'Redis', 'Event-Driven', 'JSON:API', 'Webhooks'],
            'accentClass' => 'text-blue-600 dark:text-pale-night-blue',
            'accentColor' => 'var(--color-pale-night-blue)',
        ],
        [
            'key' => 'database',
            'title' => 'Databases & Data Layer',
            'summary' => 'PostgreSQL, MySQL & Redis',
            'eyebrow' => 'Data Layer · SQL & Redis',
            'headline' => 'Databases that behave under load',
            'description' => 'Relational modeling in PostgreSQL and low-latency Redis caching, built for query speed and data integrity.',
            'specs' => [
                ['title' => 'Relational Stores', 'body' => 'PostgreSQL, MySQL, and SQLite backed by strict ACID guarantees and clean constraints.'],
                ['title' => 'Caching & In-Memory', 'body' => 'Redis for fast sessions, queues, rate limiting, and real-time state.'],
                ['title' => 'Schemas That Scale', 'body' => 'Data models that evolve with the product instead of locking teams into early guesses.'],
                ['title' => 'Query Profiling', 'body' => 'Indexes tuned for both reads and writes, catching slow queries before users ever feel them.'],
            ],
            'tags' => ['PostgreSQL', 'MySQL', 'Redis', 'SQLite', 'Data Modeling', 'Optimization'],
            'accentClass' => 'text-ink-amber dark:text-pale-night-yellow',
            'accentColor' => 'var(--color-pale-night-yellow)',
        ],
        [
            'key' => 'observability',
            'title' => 'Observability & System Reliability',
            'summary' => 'Telemetry, logging & tracing',
            'eyebrow' => 'Reliability · SRE',
            'headline' => 'Catching issues before users do',
            'description' => 'Telemetry, structured logging, and distributed tracing that catch bottlenecks on a dashboard before they ever reach support.',
            'specs' => [
                ['title' => 'Metrics & Tracing', 'body' => 'Grafana dashboards and OTLP telemetry that follow requests across services.'],
                ['title' => 'Alerts That Matter', 'body' => 'Paging on real user pain, like error rates and latency spikes, not noisy CPU warnings.'],
                ['title' => 'Structured Logging', 'body' => 'Queryable, structured logs that turn production fires into two-minute root causes.'],
                ['title' => 'Deploy-Aware Dashboards', 'body' => 'Releases annotated on every graph, tying each regression back to the deploy that caused it.'],
            ],
            'tags' => ['Grafana', 'OTLP', 'Prometheus', 'Logging', 'Tracing'],
            'accentClass' => 'text-ink-rose dark:text-pale-night-red',
            'accentColor' => 'var(--color-pale-night-red)',
        ],
        [
            'key' => 'devops',
            'title' => 'Deployment & Infrastructure',
            'summary' => 'Zero-downtime, automated releases',
            'eyebrow' => 'Delivery · CI/CD & IaC',
            'headline' => 'Shipping without downtime',
            'description' => 'Automated deployments, containerized environments, and cloud infrastructure built for calm, predictable releases.',
            'specs' => [
                ['title' => 'Docker & CI/CD', 'body' => 'Multi-stage builds, artifact caching, and GitHub Actions that catch bugs before staging.'],
                ['title' => 'Infrastructure as Code', 'body' => 'Ansible and Terraform keep dev and production in lockstep, with no drift.'],
                ['title' => 'Zero-Downtime Releases', 'body' => 'Automated deploys that make shipping routine, safe, and completely boring.'],
                ['title' => 'Cloud Environments', 'body' => 'Laravel Cloud by default; AWS and Google Cloud when it\'s mission-critical.'],
            ],
            'tags' => ['Docker', 'AWS', 'GitHub Actions', 'Ansible', 'Terraform', 'CI/CD'],
            'accentClass' => 'text-ink-green dark:text-pale-night-green',
            'accentColor' => 'var(--color-pale-night-green)',
        ],
        [
            'key' => 'engineering',
            'title' => 'Engineering Standards & Craft',
            'summary' => 'Tests, types & clean history',
            'eyebrow' => 'Craft · Every Codebase',
            'headline' => 'Code you enjoy coming back to',
            'description' => 'SOLID principles where they help, strict static analysis, and Pest or PHPUnit suites treated as core design tools.',
            'specs' => [
                ['title' => 'Testing as Design', 'body' => 'Pest and PHPUnit lock down behavior so anyone on the team can refactor fearlessly.'],
                ['title' => 'Type Safety', 'body' => 'TypeScript and strict PHPStan catch contract mismatches long before code review.'],
                ['title' => 'Pragmatic SOLID', 'body' => 'Principles applied where they help the code, not as ceremony.'],
                ['title' => 'Clean History', 'body' => 'Commits that explain the "why" for the next engineer, paired with disciplined dependency hygiene.'],
            ],
            'tags' => ['Testing', 'SOLID', 'PHPStan', 'TypeScript', 'Clean Code', 'Refactoring'],
            'accentClass' => 'text-purple-600 dark:text-pale-night-purple',
            'accentColor' => 'var(--color-pale-night-purple)',
        ],
        [
            'key' => 'frontend',
            'title' => 'Frontend Architecture & Design Systems',
            'summary' => 'Tailwind, Vue & React',
            'eyebrow' => 'Interfaces · Design to Code',
            'headline' => 'Bridging design and code',
            'description' => 'Turning Figma designs into crisp, accessible interfaces with Tailwind CSS and modern reactive components.',
            'specs' => [
                ['title' => 'Design Systems', 'body' => 'Reusable components, tokens, and accessible patterns that give teams real leverage.'],
                ['title' => 'Vue, React & TypeScript', 'body' => 'Vue for clean SPAs, React when complexity demands it, and TypeScript across the board.'],
                ['title' => 'Figma to Code', 'body' => 'Close collaboration with designers from early prototypes through the final browser details.'],
                ['title' => 'Accessible & Responsive', 'body' => 'Semantic HTML, keyboard-friendly interactions, and modern CSS that holds up on every screen.'],
            ],
            'tags' => ['Vue', 'React', 'TypeScript', 'Tailwind', 'Figma', 'GSAP'],
            'accentClass' => 'text-cyan-700 dark:text-pale-night-teal',
            'accentColor' => 'var(--color-pale-night-teal)',
        ],
    ],

];
