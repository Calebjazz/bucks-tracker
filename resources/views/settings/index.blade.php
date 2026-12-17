<x-layouts.app title="Settings" description="Manage your profile, preferences and security.">
    <div class="flex flex-col gap-6">
        <section class="grid gap-4 lg:grid-cols-3 lg:gap-8" aria-labelledby="profile-heading">
            <div>
                <h2 id="profile-heading" class="text-base font-semibold">Profile</h2>
                <p class="mt-1 text-sm text-muted">Your name and the email you use to sign in.</p>
            </div>
            <x-card class="lg:col-span-2">
                <form method="POST" action="{{ route('settings.profile') }}" class="flex flex-col gap-5">
                    @csrf
                    @method('PUT')

                    <x-form.input label="Full name" name="name" icon="user" :value="$user->name" autocomplete="name" required />
                    <x-form.input label="Email address" name="email" type="email" icon="mail" :value="$user->email" autocomplete="email" required />

                    <div class="flex justify-end border-t border-line pt-4">
                        <x-button type="submit" icon="check">Save profile</x-button>
                    </div>
                </form>
            </x-card>
        </section>

        <hr class="border-line">

        <section class="grid gap-4 lg:grid-cols-3 lg:gap-8" aria-labelledby="appearance-heading">
            <div>
                <h2 id="appearance-heading" class="text-base font-semibold">Appearance</h2>
                <p class="mt-1 text-sm text-muted">Choose a theme, or let BucksFlow follow your device setting.</p>
            </div>
            <div class="rounded-xl border border-line bg-surface p-5 shadow-xs sm:p-6 lg:col-span-2">
                <fieldset>
                    <legend class="mb-3 text-sm font-medium text-ink">Theme</legend>
                    <div class="grid gap-3 sm:grid-cols-3">
                        @foreach ([
                            'system' => ['label' => 'System', 'icon' => 'monitor', 'hint' => 'Match your device'],
                            'light' => ['label' => 'Light', 'icon' => 'sun', 'hint' => 'Always light'],
                            'dark' => ['label' => 'Dark', 'icon' => 'moon', 'hint' => 'Always dark'],
                        ] as $value => $option)
                            <label class="flex cursor-pointer items-center gap-3 rounded-lg border border-line p-3.5 transition hover:border-slate-300 has-checked:border-brand-600 has-checked:bg-brand-50 has-checked:ring-3 has-checked:ring-brand-600/15 has-focus-visible:outline-2 has-focus-visible:outline-brand-600 dark:has-checked:bg-brand-500/10">
                                <input type="radio" name="theme" value="{{ $value }}" data-theme-option class="sr-only" @checked($value === 'system')>
                                <span class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-ink">
                                    <x-icon :name="$option['icon']" class="size-4.5" />
                                </span>
                                <span>
                                    <span class="block text-sm font-medium text-ink">{{ $option['label'] }}</span>
                                    <span class="block text-xs text-muted">{{ $option['hint'] }}</span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>
            </div>
        </section>

        <hr class="border-line">

        <section class="grid gap-4 lg:grid-cols-3 lg:gap-8" aria-labelledby="preferences-heading">
            <div>
                <h2 id="preferences-heading" class="text-base font-semibold">Preferences</h2>
                <p class="mt-1 text-sm text-muted">How amounts and dates are shown across BucksFlow.</p>
            </div>
            <x-card class="lg:col-span-2">
                <form method="POST" action="{{ route('settings.preferences') }}" class="flex flex-col gap-5">
                    @csrf
                    @method('PUT')

                    <div class="grid gap-5 sm:grid-cols-2">
                        <x-form.select label="Currency" name="currency" required>
                            @foreach ($currencies as $code => $currencyLabel)
                                <option value="{{ $code }}" @selected(old('currency', $user->currency) === $code)>{{ $currencyLabel }}</option>
                            @endforeach
                        </x-form.select>

                        <x-form.select label="Week starts on" name="week_start" required>
                            @foreach ($weekStarts as $day => $dayLabel)
                                <option value="{{ $day }}" @selected(old('week_start', $user->week_start) === $day)>{{ $dayLabel }}</option>
                            @endforeach
                        </x-form.select>
                    </div>

                    <div class="flex justify-end border-t border-line pt-4">
                        <x-button type="submit" icon="check">Save preferences</x-button>
                    </div>
                </form>
            </x-card>
        </section>

        <hr class="border-line">

        <section class="grid gap-4 lg:grid-cols-3 lg:gap-8" aria-labelledby="password-heading">
            <div>
                <h2 id="password-heading" class="text-base font-semibold">Change password</h2>
                <p class="mt-1 text-sm text-muted">Use a long, unique password to keep your account secure.</p>
            </div>
            <x-card class="lg:col-span-2">
                <form method="POST" action="{{ route('settings.password') }}" class="flex flex-col gap-5">
                    @csrf
                    @method('PUT')

                    <x-form.input label="Current password" name="current_password" type="password" icon="lock" autocomplete="current-password" required />
                    <x-form.input label="New password" name="password" type="password" icon="lock" autocomplete="new-password"
                        hint="At least 8 characters with upper and lower case letters, a number and a symbol." required />
                    <x-form.input label="Confirm new password" name="password_confirmation" type="password" icon="lock" autocomplete="new-password" required />

                    <div class="flex justify-end border-t border-line pt-4">
                        <x-button type="submit" icon="check">Update password</x-button>
                    </div>
                </form>
            </x-card>
        </section>
    </div>
</x-layouts.app>
