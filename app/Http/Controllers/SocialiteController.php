<?php

namespace App\Http\Controllers;

use App\Models\User;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class SocialiteController extends Controller
{
    public function redirectToGoogle(Request $request)
    {
        $requestedRole = $request->query('role', 'member');
        if (! in_array($requestedRole, ['member', 'creator', 'admin'], true)) {
            $requestedRole = 'member';
        }
        session(['google_login_role' => $requestedRole]);

        return Socialite::driver('google')
            ->with(['prompt' => 'select_account'])
            ->redirect();
    }

    public function handleGoogleCallback(Request $request)
    {
        $targetRole = session('google_login_role', 'member');
        if (! in_array($targetRole, ['member', 'creator', 'admin'], true)) {
            $targetRole = 'member';
        }
        session()->forget('google_login_role');

        try {
            // PERBAIKAN: Gunakan Guzzle client tanpa merusak instansiasi driver,
            // atau jika masih bermasalah di lokal gunakan ->stateless()
            $googleUser = Socialite::driver('google')
                ->setHttpClient(new Client(['verify' => false]))
                ->stateless() // Menghindari InvalidStateException akibat Mismatch State di Localhost
                ->user();

            // Cari berdasarkan google_id atau email
            $user = User::where('google_id', $googleUser->getId())
                ->orWhere('email', $googleUser->getEmail())
                ->first();

            // Validasi keamanan ketat untuk login Google melalui tab Admin
            if ($targetRole === 'admin') {
                if (! $user) {
                    return redirect('/?role=admin#masuk')
                        ->with('error', 'Akun Google ini tidak terdaftar sebagai Administrator.');
                }

                if ($user->role !== 'admin') {
                    $roleLabel = ucfirst($user->role);

                    return redirect('/?role=admin#masuk')
                        ->with('error', 'Akun Google ini terdaftar sebagai '.$roleLabel.', bukan Administrator. Silakan masuk melalui tab '.$roleLabel.'.');
                }
            }

            if (! $user) {
                // Prioritaskan admin jika email/nama mengandung 'admin'
                $role = (strtolower($googleUser->getName()) === 'admin' || str_contains(strtolower($googleUser->getEmail()), 'admin'))
                    ? 'admin'
                    : $targetRole;

                $user = User::create([
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'email_verified_at' => now(),
                    'google_id' => $googleUser->getId(),
                    'role' => $role,
                    'password' => Hash::make(Str::random(16)),
                ]);
            } else {
                // Tautkan google_id jika user mendaftar lewat manual sebelumnya
                if (! $user->google_id) {
                    $user->update(['google_id' => $googleUser->getId()]);
                }
                if (! $user->hasVerifiedEmail()) {
                    $user->markEmailAsVerified();
                }
            }

            Auth::login($user);
            $request->session()->regenerate();

            return redirect()->route('dashboard')->with('success', 'Berhasil masuk dengan akun Google!');
        } catch (\Exception $e) {
            return redirect('/?role='.$targetRole.'#masuk')
                ->with('error', 'Gagal masuk menggunakan Google: '.$e->getMessage());
        }
    }
}
