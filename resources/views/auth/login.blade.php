<x-layouts.guest title="Sign in">
    <h1 class="text-2xl font-semibold tracking-tight text-ink">Welcome back</h1>
    <p class="mt-2 text-sm text-muted">Sign in to continue to BucksFlow.</p>

    @if (session('status'))
        <p class="mt-4 rounded-lg border border-brand-200 bg-brand-50 px-3 py-2 text-sm text-brand-800">{{ session('status') }}</p>
    @endif

    <form method="POST" action="{{ route('login') }}" class="mt-8 flex flex-col gap-5">
        @csrf
        <x-form.input label="Email address" name="email" type="email" icon="mail" autocomplete="email" required maxlength="255" />
        <x-form.input label="Password" name="password" type="password" icon="lock" autocomplete="current-password" required maxlength="255">
            <x-slot:aside>
                <a href="{{ route('password.request') }}" class="text-sm font-semibold text-brand-700 hover:underline dark:text-brand-400">Forgot password?</a>
            </x-slot:aside>
        </x-form.input>
        <label class="flex items-center gap-2 text-sm text-muted">
            <input type="checkbox" name="remember" value="1" class="size-4 rounded border-line text-brand-600 focus:ring-brand-600/15">
            Keep me signed in
        </label>
        <x-button type="submit" size="lg" class="w-full">Sign in</x-button>
    </form>

    <p class="mt-8 text-center text-sm text-muted">
        New to BucksFlow?
        <a href="{{ route('register') }}" class="font-semibold text-brand-700 dark:text-brand-400 hover:text-brand-800 dark:hover:text-brand-300 hover:underline">Create an account</a>
    </p>
</x-layouts.guest>
