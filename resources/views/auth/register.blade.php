<x-layouts.guest title="Create your account">
    <h1 class="text-2xl font-semibold tracking-tight text-ink">Create your account</h1>
    <p class="mt-2 text-sm text-muted">Account creation is unavailable until authentication is connected.</p>

    <x-button :href="route('home')" size="lg" class="mt-8 w-full">Return to home</x-button>

    <p class="mt-8 text-center text-sm text-muted">
        Already have an account?
        <a href="{{ route('login') }}" class="font-semibold text-brand-700 dark:text-brand-400 hover:text-brand-800 dark:hover:text-brand-300 hover:underline">Sign in</a>
    </p>
</x-layouts.guest>
