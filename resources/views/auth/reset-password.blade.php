<x-layouts.guest title="Reset your password">
    <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-muted hover:text-ink">
        <x-icon name="arrow-left" class="size-4" /> Back to sign in
    </a>

    <h1 class="mt-6 text-2xl font-semibold tracking-tight text-ink">Reset your password</h1>
    <p class="mt-2 text-sm text-muted">Choose a strong new password for your account.</p>

    <form method="POST" action="{{ route('password.update') }}" class="mt-8 flex flex-col gap-5">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <x-form.input label="Email address" name="email" type="email" icon="mail" :value="$email" autocomplete="email" required maxlength="255" />
        <x-form.input label="New password" name="password" type="password" icon="lock" autocomplete="new-password" required minlength="8" maxlength="255"
            hint="Use at least 8 characters with uppercase, lowercase, a number and a symbol." />
        <x-form.input label="Confirm password" name="password_confirmation" type="password" icon="lock" autocomplete="new-password" required minlength="8" maxlength="255" />
        <x-button type="submit" size="lg" class="w-full">Reset password</x-button>
    </form>
</x-layouts.guest>
