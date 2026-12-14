<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\User;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;

class GoogleAuthController extends Controller
{
    // Mengarahkan pengguna ke halaman login Google.
    public function redirect(): RedirectResponse
    {
        return Socialite::driver('google')->redirect();
    }

    // Menerima callback dari Google setelah login.
    public function callback(): RedirectResponse
    {
        try {
            $google = Socialite::driver('google')->user();
        } catch (InvalidStateException) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Sesi login Google tidak valid. Silakan coba lagi.']);
        }

        $googleId = $google->getId();
        $email = $google->getEmail();

        if (! $googleId || ! $email) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Akun Google tidak memiliki identitas yang valid.']);
        }

        $user = User::where('google_id', $googleId)
            ->orWhere('email', $email)
            ->first();

        if ($user) {
            $user->update([
                'google_id' => $googleId,
                'avatar' => $google->getAvatar(),
            ]);
        } else {
            $user = User::create([
                'name' => $google->getName() ?: Str::before($email, '@'),
                'email' => $email,
                'google_id' => $googleId,
                'avatar' => $google->getAvatar(),
                'password' => Str::random(32),
            ]);
            $user->assignRole('warga');
        }

        Auth::login($user, true);

        return $this->redirectSetelahLogin();
    }

    private function redirectSetelahLogin(): RedirectResponse
    {
        $default = Auth::user()->hasAnyRole(['admin', 'staff'])
            ? route('admin.dashboard')
            : route('akun');

        return redirect()->intended($default);
    }
}
