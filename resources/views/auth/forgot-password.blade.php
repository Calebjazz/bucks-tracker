<x-layouts.guest title="Forgot your password">
    <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-muted hover:text-ink">
        <x-icon name="arrow-left" class="size-4" /> Back to sign in
    </a>

    <h1 class="mt-6 text-2xl font-semibold tracking-tight text-ink">Forgot your password?</h1>
    <p class="mt-2 text-sm text-muted">Enter your email and we’ll send you a reset link.</p>

    @if (session('status'))
        <p class="mt-4 rounded-lg border border-brand-200 bg-brand-50 px-3 py-2 text-sm text-brand-800">{{ session('status') }}</p>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="mt-8 flex flex-col gap-5">
        @csrf
        <x-form.input label="Email address" name="email" type="email" icon="mail" autocomplete="email" required maxlength="255" />
        <x-button type="submit" size="lg" class="w-full">Send reset link</x-button>
    </form>
</x-layouts.guest>
