<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use App\Models\Admin;

class ProfileController extends Controller
{
    public function index()
    {
        $admin = Admin::find(session('admin.id'));

        if (!$admin) {
            return redirect()->route('login');
        }

        return view('admin.profile.index', compact('admin'));
    }

    public function update(Request $request)
    {
        $admin = Admin::find(session('admin.id'));

        if (!$admin) {
            return redirect()->route('login');
        }

        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:admins,email,' . $admin->id,
            'password_saat_ini' => 'nullable|string',
            'password_baru' => 'nullable|string|min:6',
        ]);

        $admin->nama = $request->nama;
        $admin->email = $request->email;

        if ($request->filled('password_baru')) {

            if (!$request->filled('password_saat_ini')) {
                return back()
                    ->withErrors([
                        'password_saat_ini' => 'Password saat ini wajib diisi.'
                    ])
                    ->withInput();
            }

            if (!Hash::check($request->password_saat_ini, $admin->password)) {
                return back()
                    ->withErrors([
                        'password_saat_ini' => 'Password saat ini salah.'
                    ])
                    ->withInput();
            }

            $admin->password = Hash::make($request->password_baru);
        }

        $admin->save();

        Session::put('admin', [
            'id' => $admin->id,
            'nama' => $admin->nama,
            'email' => $admin->email
        ]);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}