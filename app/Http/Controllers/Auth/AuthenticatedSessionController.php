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
                'email' => 'admin.fst@uinjkt.ac.id',
                'unit' => 'Subbagian Umum & Sarpras FST',
            ],
            [
                'role_key' => 'petugas',
                'name' => 'Rizky Pratama, A.Md.T.',
                'email' => 'teknisi.sarpras@uinjkt.ac.id',
                'unit' => 'Teknisi Gedung FST',
            ],
            [
                'role_key' => 'petugas',
                'name' => 'Siti Nurhaliza, S.T.',
                'email' => 'pranata.plt@uinjkt.ac.id',
                'unit' => 'Pranata Laboratorium PLT FST',
            ],
            [
                'role_key' => 'pelapor',
                'name' => 'Nadia Putri Maharani',
                'email' => 'mahasiswa.ti@mhs.uinjkt.ac.id',
                'unit' => 'Mahasiswa Teknik Informatika',
            ],
            [
                'role_key' => 'pelapor',
                'name' => 'Ir. Bagus Santoso, M.Sc.',
                'email' => 'dosen.ti@uinjkt.ac.id',
                'unit' => 'Dosen Teknik Informatika',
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
