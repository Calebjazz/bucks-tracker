<x-layouts.guest title="Create your account">
    <h1 class="text-2xl font-semibold tracking-tight text-ink">Create your account</h1>
    <p class="mt-2 text-sm text-muted">Start tracking where every shilling goes.</p>

    <form method="POST" action="{{ route('register') }}" class="mt-8 flex flex-col gap-5">
        @csrf
        <x-form.input label="Full name" name="name" type="text" icon="user" autocomplete="name" required maxlength="255" />
        <x-form.input label="Email address" name="email" type="email" icon="mail" autocomplete="email" required maxlength="255" />
        <x-form.input label="Password" name="password" type="password" icon="lock" autocomplete="new-password" required minlength="8" maxlength="255"
            hint="Use at least 8 characters with uppercase, lowercase, a number and a symbol." />
        <x-form.input label="Confirm password" name="password_confirmation" type="password" icon="lock" autocomplete="new-password" required minlength="8" maxlength="255" />
        <label class="flex items-start gap-2 text-sm text-muted">
            <input type="checkbox" name="terms" value="1" required class="mt-0.5 size-4 rounded border-line text-brand-600 focus:ring-brand-600/15">
            <span>I agree to the terms and privacy policy.</span>
        </label>
        @error('terms')
            <p class="text-xs font-medium text-red-600 dark:text-red-400">{{ $message }}</p>
        @enderror
        <x-button type="submit" size="lg" class="w-full">Create account</x-button>
    </form>

    <p class="mt-8 text-center text-sm text-muted">
        Already have an account?
        <a href="{{ route('login') }}" class="font-semibold text-brand-700 dark:text-brand-400 hover:text-brand-800 dark:hover:text-brand-300 hover:underline">Sign in</a>
    </p>
</x-layouts.guest>
