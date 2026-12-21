<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        $user = Auth::user();

        // Cek apakah role user sesuai dengan izin rute
        if (in_array($user->role, $roles)) {
            return $next($request);
        }

        // Jika salah kamar, arahkan otomatis ke dashboard masing-masing role
        return match ($user->role) {
            'pemohon_tni'   => redirect()->route('tni.dashboard'),
            'panitera'      => redirect()->route('panitera.dashboard'),
            'umum_keuangan' => redirect()->route('umku.dashboard'),
            'admin_ptip'    => redirect()->route('ptip.dashboard'),
            default         => redirect()->route('dashboard'),
        };
    }
}