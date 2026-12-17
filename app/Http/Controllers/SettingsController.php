<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class SettingsController extends Controller
{
    /**
     * Currencies a user can choose to display amounts in.
     *
     * @var array<string, string>
     */
    public const CURRENCIES = [
        'TZS' => 'Tanzanian Shilling (TZS)',
        'KES' => 'Kenyan Shilling (KES)',
        'UGX' => 'Ugandan Shilling (UGX)',
        'USD' => 'US Dollar (USD)',
        'EUR' => 'Euro (EUR)',
        'GBP' => 'British Pound (GBP)',
    ];

    /**
     * Days a user's week can start on.
     *
     * @var array<string, string>
     */
    public const WEEK_STARTS = [
        'monday' => 'Monday',
        'sunday' => 'Sunday',
        'saturday' => 'Saturday',
    ];

    public function index(Request $request): View
    {
        return view('settings.index', [
            'user' => $request->user(),
            'currencies' => self::CURRENCIES,
            'weekStarts' => self::WEEK_STARTS,
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user)],
        ]);

        $user->fill($validated);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return redirect()->route('settings')
            ->with('status', 'Profile updated.');
    }

    public function updatePreferences(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'currency' => ['required', 'string', Rule::in(array_keys(self::CURRENCIES))],
            'week_start' => ['required', 'string', Rule::in(array_keys(self::WEEK_STARTS))],
        ]);

        $request->user()->update($validated);

        return redirect()->route('settings')
            ->with('status', 'Preferences updated.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()->symbols()],
        ]);

        $request->user()->update(['password' => $validated['password']]);

        return redirect()->route('settings')
            ->with('status', 'Password updated.');
    }
}
