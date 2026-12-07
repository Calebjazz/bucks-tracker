<x-layouts.guest title="Sign in">
    <h1 class="text-2xl font-semibold tracking-tight text-ink">Welcome back</h1>
    <p class="mt-2 text-sm text-muted">Sign-in is unavailable until authentication is connected.</p>

    <x-button :href="route('home')" size="lg" class="mt-8 w-full">Return to home</x-button>

    <p class="mt-8 text-center text-sm text-muted">
        New to BucksFlow?
        <a href="{{ route('register') }}" class="font-semibold text-brand-700 dark:text-brand-400 hover:text-brand-800 dark:hover:text-brand-300 hover:underline">Create an account</a>
    </p>
</x-layouts.guest>
