<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Middleware\SetLocale;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        $demoAccounts = [
            [
                'role_key' => 'admin',
                'name' => 'Dr. Hendra Wijaya, M.Kom.',
                'email' => 'admin@fst.ac.id',
                'unit' => 'Subbagian Umum & Sarpras FST',
            ],
            [
                'role_key' => 'petugas',
                'name' => 'Rizky Pratama, A.Md.T.',
                'email' => 'petugas1@fst.ac.id',
                'unit' => 'Unit Jaringan & Lab Komputasi',
            ],
            [
                'role_key' => 'pelapor',
                'name' => 'Nadia Putri Maharani',
                'email' => 'mahasiswa@fst.ac.id',
                'unit' => 'S1 Informatika',
            ],
        ];

        return view('auth.login', [
            'demoAccounts' => $demoAccounts,
        ]);
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $hadExplicitSessionLocale = $request->session()->has('locale');
        $currentSessionLocale = $request->session()->get('locale');

        $request->session()->regenerate();

        $user = $request->user();

        if ($hadExplicitSessionLocale && in_array($currentSessionLocale, SetLocale::SUPPORTED_LOCALES, true)) {
            $request->session()->put('locale', $currentSessionLocale);
        } elseif ($user && in_array($user->preferred_locale, SetLocale::SUPPORTED_LOCALES, true)) {
            $request->session()->put('locale', $user->preferred_locale);
        }

        return redirect()->intended(route('dashboard'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        $locale = $request->session()->get('locale', app()->getLocale());

        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();
        $request->session()->put('locale', $locale);

        return redirect()->route('login');
    }
}
