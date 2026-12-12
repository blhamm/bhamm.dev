<div data-exploring class="flex items-start gap-3 border-t border-zinc-200 bg-pale-night-black/[2.5%] px-6 pt-4 pb-4.5 lg:min-h-24 dark:border-frame dark:bg-black/10">
    <span class="bg-pale-night-green mt-1.5 size-2 shrink-0 rounded-full ring-4 ring-pale-night-green/15"></span>
    <div>
        <p class="text-ink-green dark:text-pale-night-green mb-1 text-[13px] tracking-[0.2em] uppercase dark:opacity-80">Currently Exploring</p>
        {{-- Terminal output with a resting cursor. The prompt hangs out into the gutter under the
             dot, so the text itself lines up with the label. The link's hit area reaches 44px
             through ::after, so it doesn't open up the tight lines. --}}
        <p class="text-pale-night-black/70 dark:text-pale-night-white/70 -ml-4 -indent-4 pl-4 text-sm leading-5">
            <span aria-hidden="true" class="text-ink-green/70 dark:text-pale-night-green/60 inline-block w-4 indent-0">&gt;</span>Go, Kubernetes, and Rust, plus <a href="https://pkg.go.dev/go.laravel.com" target="_blank" rel="noopener" class="relative text-pale-night-black underline decoration-pale-night-black/30 underline-offset-2 transition-colors after:absolute after:inset-x-0 after:-inset-y-3 after:content-[''] hover:decoration-current dark:text-pale-night-white dark:decoration-white/30">Laravel for Go</a>, Laravel's own Go framework.<span aria-hidden="true" class="bg-ink-green/70 dark:bg-pale-night-green/70 ml-1 inline-block h-3.5 w-[7px] -translate-y-px align-middle indent-0"></span>
        </p>
    </div>
</div>
