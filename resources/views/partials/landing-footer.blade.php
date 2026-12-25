<footer class="border-t border-[#E2E8F0] bg-[#F8FAFC] px-5 pt-14 pb-20 text-[#0f172a] sm:px-8 sm:pt-16 sm:pb-16 dark:border-white/10 dark:bg-[#111827] dark:text-slate-100 motion-safe:transition-colors motion-safe:duration-500 motion-reduce:transition-none">
    <div class="mx-auto max-w-[1200px]">
        <div class="flex flex-col justify-between gap-12 sm:flex-row sm:gap-8">
            <div class="max-w-sm">
                <a href="{{ url('/') }}" data-brand-kind="image" style="--brand-mask-image: url('{{ asset('assets/brand/recall-wordmark-italic-blue.svg') }}')" aria-label="Recall home" class="recall-brand-link inline-flex rounded-sm focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#2563EB]">
                    <img src="{{ asset('assets/brand/recall-wordmark-italic-blue.svg') }}" width="150" height="69" alt="" class="recall-brand-mark block h-auto w-[150px]">
                </a>
                <p class="mt-3 text-base text-[#475569] dark:text-slate-300">Stop rereading. Start recalling.</p>
            </div>
            <nav aria-label="Footer" class="grid grid-cols-2 gap-x-12 gap-y-8 sm:grid-cols-3 sm:gap-x-16">
                <div>
                    <h2 class="mb-1 text-sm font-bold">Product</h2>
                    <ul class="space-y-0.5">
                        <li>
                            <a href="{{ url('/') }}#features" class="landing-link-underline inline-flex min-h-11 items-center rounded-sm text-sm text-[#475569] hover:text-[#2563EB] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2563EB] dark:text-slate-300 dark:hover:text-blue-400 [background-position:left_0_bottom_8px]">Features</a>
                        </li>
                        <li>
                            <a href="{{ url('/') }}#how-it-works" class="landing-link-underline inline-flex min-h-11 items-center rounded-sm text-sm text-[#475569] hover:text-[#2563EB] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2563EB] dark:text-slate-300 dark:hover:text-blue-400 [background-position:left_0_bottom_8px]">How it works</a>
                        </li>
                        <li>
                            <a href="{{ route('docs') }}" class="landing-link-underline inline-flex min-h-11 items-center rounded-sm text-sm text-[#475569] hover:text-[#2563EB] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2563EB] dark:text-slate-300 dark:hover:text-blue-400 [background-position:left_0_bottom_8px]">Docs</a>
                        </li>
                    </ul>
                </div>
                <div>
                    <h2 class="mb-1 text-sm font-bold">Account</h2>
                    <ul class="space-y-0.5">
                        <li>
                            <a href="{{ route('login') }}" class="landing-link-underline inline-flex min-h-11 items-center rounded-sm text-sm text-[#475569] hover:text-[#2563EB] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2563EB] dark:text-slate-300 dark:hover:text-blue-400 [background-position:left_0_bottom_8px]">Sign in</a>
                        </li>
                        <li>
                            <a href="{{ route('register') }}" class="landing-link-underline inline-flex min-h-11 items-center rounded-sm text-sm text-[#475569] hover:text-[#2563EB] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2563EB] dark:text-slate-300 dark:hover:text-blue-400 [background-position:left_0_bottom_8px]">Create account</a>
                        </li>
                    </ul>
                </div>
                <div>
                    <h2 class="mb-1 text-sm font-bold">Legal</h2>
                    <ul class="space-y-0.5">
                        <li>
                            <a href="{{ route('privacy') }}" class="landing-link-underline inline-flex min-h-11 items-center rounded-sm text-sm text-[#475569] hover:text-[#2563EB] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2563EB] dark:text-slate-300 dark:hover:text-blue-400 [background-position:left_0_bottom_8px]">Privacy Policy</a>
                        </li>
                        <li>
                            <a href="{{ route('terms') }}" class="landing-link-underline inline-flex min-h-11 items-center rounded-sm text-sm text-[#475569] hover:text-[#2563EB] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2563EB] dark:text-slate-300 dark:hover:text-blue-400 [background-position:left_0_bottom_8px]">Terms of Use</a>
                        </li>
                    </ul>
                </div>
            </nav>
        </div>
        <div class="mt-12 flex flex-wrap items-center justify-between gap-x-6 gap-y-2 border-t border-[#E2E8F0] pt-5 text-sm text-[#64748B] dark:border-white/10 dark:text-slate-400">
            <p>© {{ date('Y') }} Recall · v{{ config('app.version') }}</p>
            <div class="flex flex-wrap items-center gap-x-5">
                <a href="https://github.com/tonyyyzxc/Recall" target="_blank" rel="noopener noreferrer" class="landing-link-underline inline-flex min-h-11 items-center rounded-sm hover:text-[#2563EB] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2563EB] dark:hover:text-blue-400 [background-position:left_0_bottom_8px]">GitHub</a>
                <p>Developed by tonyyyzxc</p>
            </div>
        </div>
    </div>
</footer>
<a href="#top" data-back-to-top aria-label="Back to top" aria-hidden="true" tabindex="-1" class="pointer-events-none invisible fixed bottom-5 right-5 z-50 inline-flex size-12 translate-y-2 items-center justify-center rounded-full bg-[#2563EB] text-white shadow-[0_8px_24px_rgba(37,99,235,0.3)] opacity-0 motion-safe:transition motion-safe:duration-200 motion-safe:ease-out hover:-translate-y-0.5 hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#2563EB] motion-reduce:transition-none">
    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-5">
        <path d="M12 19V5m-7 7 7-7 7 7"/>
    </svg>
</a>
