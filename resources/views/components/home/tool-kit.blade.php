{{-- mb-12 beats space-y-24 so the rule below is the grid's bottom line. --}}
<div class="relative mx-auto mb-12 w-full max-w-7xl px-4 sm:px-6 lg:px-8">
    <section id="kit" class="space-y-8">
        <h2 class="typing-animation visible text-pale-night-black dark:text-pale-night-white text-xl font-bold md:text-3xl">
            My Tool Kit
        </h2>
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

            {{-- Ruled like the gear grid: each tool is its own cell on the grid's line color. --}}
            <div class="bg-pale-night-white dark:bg-pale-night-black md:col-span-12">
                <h3 class="text-pale-night-black/50 dark:text-pale-night-white/50 px-6 pt-6 pb-6 text-[13px] font-bold tracking-[0.2em] uppercase sm:px-8 sm:pt-8">Tool Kit</h3>
                <div class="grid gap-px border-t border-zinc-200 bg-zinc-200 sm:grid-cols-2 lg:grid-cols-4 dark:border-frame dark:bg-frame">
                    <x-companion-card href="https://cursor.com" name="Cursor" line="For quick multi-file changes when I want AI right in the editor.">
                        <x-slot:mark><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="text-pale-night-black dark:text-pale-night-white size-10"><path d="M11.503.131 1.891 5.678a.84.84 0 0 0-.42.726v11.188c0 .3.162.575.42.724l9.609 5.55a1 1 0 0 0 .998 0l9.61-5.55a.84.84 0 0 0 .42-.724V6.404a.84.84 0 0 0-.42-.726L12.497.131a1.01 1.01 0 0 0-.996 0M2.657 6.338h18.55c.263 0 .43.287.297.515L12.23 22.918c-.062.107-.229.064-.229-.06V12.335a.59.59 0 0 0-.295-.51l-9.11-5.257c-.109-.063-.064-.23.061-.23"/></svg></x-slot:mark>
                    </x-companion-card>
                    <x-companion-card href="https://claude.com/claude-code" name="Claude" line="Claude Code in my terminal, from refactors to copy edits.">
                        <x-slot:mark><img src="/images/kit/claude.svg" alt="" class="size-10"/></x-slot:mark>
                    </x-companion-card>
                    <x-companion-card href="https://paraframe.app" name="Paraframe" line="Design frames I can hand straight to Claude to build.">
                        <x-slot:mark><img src="/images/kit/paraframe.svg" alt="" class="size-10"/></x-slot:mark>
                    </x-companion-card>
                    {{-- Same cell as the tools beside it. Not one link: four marks, each named.
                         AWS and Google Cloud are the Devicon plain marks, in currentColor. Laravel Cloud is the footer logo's icon. --}}
                    <div class="bg-pale-night-white dark:bg-pale-night-black hover-cell-tint flex flex-col gap-8 p-6 transition-colors sm:p-8">
                        <div class="flex h-10 items-center gap-2.5">
                            <a href="https://cloud.laravel.com" target="_blank" rel="noopener" aria-label="Laravel Cloud" class="text-pale-night-black dark:text-pale-night-white inline-flex h-10 shrink-0 items-center">
                                {{-- Icon cropped from public/images/brands/laravel-cloud-logo.png. Chamfered square, three nested brackets, open center. --}}
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="4 4 98 97" fill="currentColor" fill-rule="evenodd" aria-hidden="true" class="size-8">
                                    <path d="M36 4H101V69L69 101H4V36ZM37 10H95V69H89V17H37ZM37 23H82V69H76V30H37ZM37 36H69V69H37Z"/>
                                </svg>
                            </a>
                            <a href="https://aws.amazon.com/" target="_blank" rel="noopener" aria-label="AWS" class="text-pale-night-black dark:text-pale-night-white inline-flex h-10 shrink-0 items-center">
                                {{-- The symbol is already cropped. This viewBox is the box the use paints into, not the symbol's own viewBox. --}}
                                <svg class="h-8 w-auto" viewBox="0 0 126.6 75.7" aria-hidden="true"><use href="/images/kit/aws.svg#aws"/></svg>
                            </a>
                            <a href="https://cloud.google.com/" target="_blank" rel="noopener" aria-label="Google Cloud" class="text-pale-night-black dark:text-pale-night-white inline-flex h-10 shrink-0 items-center">
                                <svg class="h-8 w-auto" viewBox="0 0 117.12 93.6" aria-hidden="true"><use href="/images/kit/google-cloud.svg#google-cloud"/></svg>
                            </a>
                            <a href="https://www.kernel.org/" target="_blank" rel="noopener" aria-label="Linux" class="inline-flex h-10 shrink-0 items-center">
                                {{-- h-8 leaves the penguin short of the 32px Laravel mark; the canvas has about 8.5% empty margin. --}}
                                <img src="/images/kit/tux-bw.svg" alt="" width="299" height="352" class="block h-[35px] w-auto dark:hidden"/>
                                <img src="/images/kit/tux-bw-inverted.svg" alt="" width="299" height="352" class="hidden h-[35px] w-auto dark:block"/>
                            </a>
                        </div>
                        <div>
                            <h4 class="text-pale-night-black dark:text-pale-night-white text-base font-semibold">Cloud & Infrastructure</h4>
                            <p class="text-pale-night-black/60 dark:text-pale-night-white/60 mt-1 text-sm leading-6">How I deploy and run production systems.</p>
                        </div>
                    </div>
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
                    <a href="https://obsidian.md/" target="_blank" rel="noopener" class="transition-transform hover:scale-110"><img src="/images/kit/obsidian.svg" alt="Obsidian" class="size-9"/></a>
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
    </section>
</div>
