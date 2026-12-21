<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = Auth::user();
        $intended = $request->session()->pull('url.intended');

        if ($intended) {
            if ($user->role === 'pemohon' && str_contains($intended, '/pemohon/')) {
                return redirect()->to($intended);
            }

            if ($user->role === 'pemohon_tni' && str_contains($intended, '/tni/')) {
                return redirect()->to($intended);
            }
        }

        return match ($user->role) {
            'pemohon_tni'   => redirect()->route('tni.dashboard'),
            'panitera'      => redirect()->route('panitera.dashboard'),
            'umum_keuangan' => redirect()->route('umku.dashboard'),
            'admin_ptip'    => redirect()->route('ptip.dashboard'),
            default         => redirect()->route('dashboard'),
        };
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}