<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;

class ForgotPasswordController extends Controller
{
    public function show()
    {
        return view('auth.forgot-password');
    }

    public function reset(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password_baru' => 'required|string|min:6',
            'password_baru_confirmation' => 'required|same:password_baru',
        ]);

        $admin = Admin::where('email', $request->email)->first();

        if (!$admin) {
            return back()->withErrors([
                'email' => 'Email admin tidak ditemukan.'
            ])->withInput();
        }

        $admin->password = Hash::make($request->password_baru);
        $admin->save();

        return redirect()->route('login')->with(
            'success',
            'Password berhasil diubah. Silakan login dengan password baru.'
        );
    }
}