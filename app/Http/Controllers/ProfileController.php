<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('profile.edit');
    }

    /**
     * Menggantikan ganti_password.php. Wajib memasukkan password lama untuk
     * verifikasi (Hash::check()) sebelum password baru disimpan — berlaku
     * sama untuk Admin maupun Pelanggan karena keduanya kini satu tabel users.
     */
    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'password_lama' => ['required'],
            'password' => ['required', 'confirmed', Rules\Password::min(6)],
        ]);

        if (! Hash::check($request->password_lama, $request->user()->password)) {
            return back()->withErrors(['password_lama' => 'Password lama salah.']);
        }

        $request->user()->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('status', 'Password berhasil diubah.');
    }
}
