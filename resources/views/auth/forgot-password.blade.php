<x-layouts.guest title="Reset your password">
    <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-muted hover:text-ink">
        <x-icon name="arrow-left" class="size-4" /> Back to sign in
    </a>

    <h1 class="mt-6 text-2xl font-semibold tracking-tight text-ink">Forgot your password?</h1>
    <p class="mt-2 text-sm text-muted">Password resets are unavailable until authentication is connected.</p>

    <x-button :href="route('login')" size="lg" class="mt-8 w-full">Back to sign in</x-button>
</x-layouts.guest>
