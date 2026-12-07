{{-- Public marketing page for BucksFlow. --}}
@php
    $navLinks = ['Features' => '#features', 'How it works' => '#how-it-works', 'Benefits' => '#benefits'];

    $features = [
        ['icon' => 'arrow-left-right', 'title' => 'Income & expense tracking', 'text' => 'Log salary, side income and every purchase in seconds. Each entry lands in the right place automatically.', 'points' => ['Add transactions in under 10 seconds', 'Search and filter your full history']],
        ['icon' => 'target', 'title' => 'Smart budget management', 'text' => 'Give every category a monthly limit and see progress at a glance — before overspending happens.', 'points' => ['Warnings at 85% of a budget', 'Daily spending allowance']],
        ['icon' => 'pie-chart', 'title' => 'Spending insights & reports', 'text' => 'Clear charts show trends month over month, so you can see where your money really goes.', 'points' => ['Six-month income vs. expense trends', 'Export reports to CSV']],
        ['icon' => 'tag', 'title' => 'Expense categories', 'text' => 'Use ready-made categories or create your own, each with an icon you can recognise instantly.', 'points' => ['Separate income and expense groups', 'Custom names and icons']],
    ];

    $steps = [
        ['icon' => 'user-plus', 'title' => 'Create your account', 'text' => 'Sign up with your email in under a minute. No credit card, no bank connection required.'],
        ['icon' => 'pen-line', 'title' => 'Record income and expenses', 'text' => 'Add what comes in and what goes out. Pick a category and you’re done.'],
        ['icon' => 'bar-chart', 'title' => 'Review your insights', 'text' => 'Watch your dashboard fill with trends, budgets and savings you can act on.'],
    ];

    $benefits = [
        ['icon' => 'eye', 'title' => 'See the full picture', 'text' => 'Balance, income, spending and budgets on a single screen — no spreadsheets to maintain.'],
        ['icon' => 'piggy-bank', 'title' => 'Save more each month', 'text' => 'Small spending patterns become easier to spot when your income and expenses are organised.'],
        ['icon' => 'shield-check', 'title' => 'Private by design', 'text' => 'Your data stays yours. We never sell it and never need access to your bank account.'],
        ['icon' => 'smartphone', 'title' => 'Works on every device', 'text' => 'A fast, responsive web app that feels at home on your phone, tablet or laptop.'],
    ];
@endphp

<x-layouts.base class="bg-surface">
    {{-- Navbar --}}
    <header class="sticky top-0 z-40 border-b border-line/70 bg-surface/95">
        <nav class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-6 px-4 sm:px-6 lg:px-8" aria-label="Main">
            <a href="{{ route('home') }}" aria-label="BucksFlow home"><x-logo /></a>

            <ul class="hidden items-center gap-8 md:flex">
                @foreach ($navLinks as $label => $href)
                    <li><a href="{{ $href }}" class="text-sm font-medium text-muted transition-colors hover:text-ink">{{ $label }}</a></li>
                @endforeach
            </ul>

            <div class="hidden items-center gap-2 md:flex">
                <x-button variant="ghost" :href="route('login')">Sign in</x-button>
                <x-button :href="route('register')">Get started</x-button>
            </div>

            <button type="button" data-toggle="mobile-nav" aria-controls="mobile-nav" aria-expanded="false" class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 md:hidden" aria-label="Toggle menu">
                <x-icon name="menu" class="size-5" />
            </button>
        </nav>

        <div id="mobile-nav" hidden class="border-t border-line px-4 pt-2 pb-4 md:hidden">
            <ul class="flex flex-col">
                @foreach ($navLinks as $label => $href)
                    <li><a href="{{ $href }}" class="block rounded-lg px-3 py-2.5 text-sm font-medium text-ink hover:bg-slate-50">{{ $label }}</a></li>
                @endforeach
            </ul>
            <div class="mt-3 grid grid-cols-2 gap-2">
                <x-button variant="secondary" :href="route('login')">Sign in</x-button>
                <x-button :href="route('register')">Get started</x-button>
            </div>
        </div>
    </header>

    <main>
        {{-- Hero --}}
        <section class="relative overflow-hidden">
            <div class="absolute inset-x-0 top-0 -z-10 h-[620px] bg-linear-to-b from-brand-50/70 dark:from-brand-500/10 to-surface" aria-hidden="true"></div>

            <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 pt-14 pb-20 sm:px-6 lg:grid-cols-[1fr_1.15fr] lg:gap-16 lg:px-8 lg:pt-20 lg:pb-28">
                <div class="max-w-xl">
                    <p class="inline-flex items-center gap-2 rounded-full border border-brand-200 dark:border-brand-500/30 bg-surface px-3 py-1 text-xs font-medium text-brand-800 dark:text-brand-300 shadow-xs">
                        <span class="size-1.5 rounded-full bg-brand-600"></span>
                        New: budget alerts before you overspend
                    </p>
                    <h1 class="mt-6 text-4xl font-semibold tracking-tight text-ink sm:text-5xl lg:text-[56px] lg:leading-[1.05]">
                        Take control of <span class="text-brand-600 dark:text-brand-400">your money.</span>
                    </h1>
                    <p class="mt-6 text-lg leading-8 text-muted">
                        BucksFlow helps you track income, monitor expenses and manage monthly budgets — so you always know where your money goes and how to keep more of it.
                    </p>
                    <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                        <x-button size="lg" :href="route('register')">Start tracking for free <x-icon name="arrow-right" class="size-4" /></x-button>
                        <x-button size="lg" variant="secondary" href="#features">Explore features</x-button>
                    </div>
                    <ul class="mt-8 flex flex-wrap gap-x-6 gap-y-2 text-sm text-muted">
                        @foreach (['Free to start', 'No credit card needed', 'Set up in 2 minutes'] as $point)
                            <li class="flex items-center gap-2"><x-icon name="check" class="size-4 text-brand-600 dark:text-brand-400" />{{ $point }}</li>
                        @endforeach
                    </ul>
                </div>

                {{-- Illustrative dashboard preview without sample financial data. --}}
                <div class="relative">
                    <div class="overflow-hidden rounded-2xl border border-line bg-canvas shadow-2xl shadow-slate-900/10">
                        <div class="flex items-center gap-2 border-b border-line bg-surface px-4 py-3" aria-hidden="true">
                            <span class="size-2.5 rounded-full bg-slate-200"></span>
                            <span class="size-2.5 rounded-full bg-slate-200"></span>
                            <span class="size-2.5 rounded-full bg-slate-200"></span>
                            <span class="ml-3 rounded-md bg-slate-100 px-3 py-1 text-[11px] text-slate-500">app.bucksflow.co.tz/dashboard</span>
                        </div>
                        <div class="p-5 sm:p-8">
                            <x-empty-state icon="wallet" title="Your finances, in one place" description="Your personal dashboard will display your own transactions and budgets here." />
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Features --}}
        <section id="features" class="scroll-mt-16 border-t border-line bg-canvas py-20 sm:py-24">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="max-w-2xl">
                    <p class="text-sm font-semibold text-brand-700 dark:text-brand-400">Features</p>
                    <h2 class="mt-2 text-3xl font-semibold tracking-tight sm:text-4xl">Everything you need to manage money, nothing you don’t.</h2>
                    <p class="mt-4 text-lg text-muted">Four focused tools that work together to give you a calm, complete view of your finances.</p>
                </div>

                <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($features as $feature)
                        <article class="flex flex-col rounded-2xl border border-line bg-surface p-6 shadow-xs transition hover:-translate-y-0.5 hover:shadow-md">
                            <span class="flex size-11 items-center justify-center rounded-xl bg-brand-50 dark:bg-brand-500/10 text-brand-700 dark:text-brand-400 ring-1 ring-brand-600/10">
                                <x-icon :name="$feature['icon']" class="size-5" />
                            </span>
                            <h3 class="mt-5 text-base font-semibold">{{ $feature['title'] }}</h3>
                            <p class="mt-2 flex-1 text-sm leading-6 text-muted">{{ $feature['text'] }}</p>
                            <ul class="mt-5 flex flex-col gap-2 border-t border-line pt-5">
                                @foreach ($feature['points'] as $point)
                                    <li class="flex items-start gap-2 text-sm text-ink"><x-icon name="check" class="mt-0.5 size-4 text-brand-600 dark:text-brand-400" />{{ $point }}</li>
                                @endforeach
                            </ul>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- How it works --}}
        <section id="how-it-works" class="scroll-mt-16 py-20 sm:py-24">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mx-auto max-w-2xl text-center">
                    <p class="text-sm font-semibold text-brand-700 dark:text-brand-400">How it works</p>
                    <h2 class="mt-2 text-3xl font-semibold tracking-tight sm:text-4xl">Clear finances in three steps</h2>
                </div>

                <div class="relative mt-14">
                    <div class="absolute top-6 right-[16%] left-[16%] hidden border-t border-dashed border-slate-300 md:block" aria-hidden="true"></div>
                <ol class="relative grid gap-10 md:grid-cols-3 md:gap-8">
                    @foreach ($steps as $step)
                        <li class="relative flex flex-col items-center text-center">
                            <span class="relative flex size-12 items-center justify-center rounded-full border border-line bg-surface text-brand-700 dark:text-brand-400 shadow-sm">
                                <x-icon :name="$step['icon']" class="size-5" />
                                <span class="absolute -top-1 -right-1 flex size-5 items-center justify-center rounded-full bg-brand-600 text-[11px] font-semibold text-white">{{ $loop->iteration }}</span>
                            </span>
                            <h3 class="mt-5 text-base font-semibold">{{ $step['title'] }}</h3>
                            <p class="mt-2 max-w-xs text-sm leading-6 text-muted">{{ $step['text'] }}</p>
                        </li>
                    @endforeach
                </ol>
                </div>
            </div>
        </section>

        {{-- Benefits --}}
        <section id="benefits" class="scroll-mt-16 py-20 sm:py-24">
            <div class="mx-auto grid max-w-7xl gap-12 px-4 sm:px-6 lg:grid-cols-[1fr_1.4fr] lg:gap-16 lg:px-8">
                <div>
                    <p class="text-sm font-semibold text-brand-700 dark:text-brand-400">Benefits</p>
                    <h2 class="mt-2 text-3xl font-semibold tracking-tight sm:text-4xl">Spend with confidence, save without stress.</h2>
                    <p class="mt-4 text-lg text-muted">BucksFlow turns scattered receipts and mobile money messages into a clear plan you can actually follow.</p>
                    <dl class="mt-10 grid grid-cols-2 gap-6 border-t border-line pt-8">
                        <div class="col-span-2">
                            <dt class="text-sm text-muted">Built for personal finance</dt>
                            <dd class="mt-1 text-base font-semibold">Track income, spending and budgets in one workspace.</dd>
                        </div>
                    </dl>
                </div>

                <div class="grid gap-x-8 gap-y-10 sm:grid-cols-2">
                    @foreach ($benefits as $benefit)
                        <div>
                            <span class="flex size-10 items-center justify-center rounded-lg bg-slate-100 text-ink">
                                <x-icon :name="$benefit['icon']" class="size-5" />
                            </span>
                            <h3 class="mt-4 text-base font-semibold">{{ $benefit['title'] }}</h3>
                            <p class="mt-2 text-sm leading-6 text-muted">{{ $benefit['text'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Final CTA --}}
        <section class="px-4 pb-20 sm:px-6 sm:pb-24 lg:px-8">
            <div class="relative mx-auto max-w-7xl overflow-hidden rounded-3xl bg-brand-700 px-6 py-16 text-center sm:px-12 sm:py-20">
                <div class="absolute inset-0 bg-[radial-gradient(circle_at_50%_0%,rgb(255_255_255/0.14),transparent_60%)]" aria-hidden="true"></div>
                <h2 class="relative text-3xl font-semibold tracking-tight text-white sm:text-4xl">Your finances, clearer than ever.</h2>
                <p class="relative mx-auto mt-4 max-w-xl text-lg text-brand-100">Get started organising your income, expenses and budgets in one place.</p>
                <div class="relative mt-8 flex flex-col justify-center gap-3 sm:flex-row">
                    <a href="{{ route('register') }}" class="inline-flex h-12 items-center justify-center gap-2 rounded-lg bg-white px-6 text-base font-semibold text-brand-800 shadow-sm transition-colors hover:bg-brand-50 focus-visible:outline-white">
                        Get started <x-icon name="arrow-right" class="size-4" />
                    </a>
                    <a href="{{ route('login') }}" class="inline-flex h-12 items-center justify-center rounded-lg px-6 text-base font-semibold text-white ring-1 ring-white/30 transition-colors hover:bg-white/10 focus-visible:outline-white">
                        Sign in
                    </a>
                </div>
            </div>
        </section>
    </main>

    {{-- Footer --}}
    <footer class="border-t border-line bg-canvas">
        <div class="mx-auto grid max-w-7xl gap-10 px-4 py-12 sm:px-6 md:grid-cols-[1.5fr_1fr_1fr_1fr] lg:px-8">
            <div class="max-w-xs">
                <x-logo />
                <p class="mt-4 text-sm leading-6 text-muted">A simple, private personal finance tracker for income, expenses and budgets.</p>
            </div>
            <div>
                <h3 class="text-sm font-semibold">Product</h3>
                <ul class="mt-4 flex flex-col gap-3 text-sm text-muted">
                    <li><a href="#features" class="hover:text-ink">Features</a></li>
                    <li><a href="#how-it-works" class="hover:text-ink">How it works</a></li>
                    <li><a href="#benefits" class="hover:text-ink">Benefits</a></li>
                </ul>
            </div>
            <div>
                <h3 class="text-sm font-semibold">Account</h3>
                <ul class="mt-4 flex flex-col gap-3 text-sm text-muted">
                    <li><a href="{{ route('register') }}" class="hover:text-ink">Create account</a></li>
                    <li><a href="{{ route('login') }}" class="hover:text-ink">Sign in</a></li>
                    <li><a href="{{ route('password.request') }}" class="hover:text-ink">Reset password</a></li>
                </ul>
            </div>
            <div>
                <h3 class="text-sm font-semibold">Legal</h3>
                <ul class="mt-4 flex flex-col gap-3 text-sm text-muted">
                    <li><a href="#" class="hover:text-ink">Privacy policy</a></li>
                    <li><a href="#" class="hover:text-ink">Terms of service</a></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-line">
            <p class="mx-auto max-w-7xl px-4 py-6 text-sm text-muted sm:px-6 lg:px-8">© {{ date('Y') }} BucksFlow. Built with Laravel &amp; Tailwind CSS.</p>
        </div>
    </footer>
</x-layouts.base>
