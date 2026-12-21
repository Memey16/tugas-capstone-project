<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'kategori_akun' => ['required', 'in:mahasiswa,tni'],
            'name'          => ['required', 'string', 'max:255'],
            'email'         => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'nomor_telepon' => ['required', 'string', 'max:20'],
            'password'      => ['required', 'confirmed', Password::defaults()],

            // Wajib jika mendaftar sebagai Prajurit TNI
            'nrp'           => ['required_if:kategori_akun,tni', 'nullable', 'string', 'max:50'],
            'pangkat_korps' => ['required_if:kategori_akun,tni', 'nullable', 'string', 'max:100'],
            'kesatuan'      => ['required_if:kategori_akun,tni', 'nullable', 'string', 'max:255'],

            // Opsional jika Mahasiswa
            'asal_instansi' => ['nullable', 'string', 'max:255'],
            'program_studi' => ['nullable', 'string', 'max:255'],
        ], [
            'nrp.required_if'           => 'NRP wajib diisi untuk pendaftaran akun Prajurit TNI.',
            'pangkat_korps.required_if' => 'Pangkat / Korps wajib diisi untuk pendaftaran akun Prajurit TNI.',
            'kesatuan.required_if'      => 'Kesatuan / Satker wajib diisi untuk pendaftaran akun Prajurit TNI.',
        ]);

        $isTni = $request->kategori_akun === 'tni';

        $user = User::create([
            'name'          => $request->name,
            'email'         => $request->email,
            'password'      => Hash::make($request->password),
            'role'          => $isTni ? 'pemohon_tni' : 'pemohon',
            'nomor_telepon' => $request->nomor_telepon,
            'nrp'           => $isTni ? $request->nrp : null,
            'pangkat_korps' => $isTni ? $request->pangkat_korps : null,
            'kesatuan'      => $isTni ? $request->kesatuan : null,
            'asal_instansi' => !$isTni ? $request->asal_instansi : $request->kesatuan,
            'program_studi' => !$isTni ? $request->program_studi : null,
        ]);

        event(new Registered($user));

        Auth::login($user);

        if ($isTni) {
            return redirect(route('tni.dashboard', absolute: false));
        }

        return redirect(route('dashboard', absolute: false));
    }
}