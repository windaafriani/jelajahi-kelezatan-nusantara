<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tentang;
use Illuminate\Http\Request;

class TentangController extends Controller
{
    public function index()
    {
        $tentang = Tentang::first();

        if (!$tentang) {
            $tentang = Tentang::create([
                'judul' => 'Tasty Food',
                'deskripsi' => '',
                'visi' => '',
                'misi' => '',
            ]);
        }

        return view('admin.tentang.index', compact('tentang'));
    }

    public function update(Request $request)
    {
        $tentang = Tentang::first();

        if (!$tentang) {
            $tentang = new Tentang();
        }

        $request->validate([
            'judul' => 'required',
            'deskripsi' => 'required',
            'visi' => 'nullable',
            'misi' => 'nullable',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'gambar_2' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'visi_gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'visi_gambar_2' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'misi_gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $tentang->judul = $request->judul;
        $tentang->deskripsi = $request->deskripsi;
        $tentang->visi = $request->visi;
        $tentang->misi = $request->misi;

        if ($request->hasFile('gambar')) {
            $tentang->gambar = $request->file('gambar')
                ->store('tentang', 'public');
        }

        if ($request->hasFile('gambar_2')) {
            $tentang->gambar_2 = $request->file('gambar_2')
                ->store('tentang', 'public');
        }

        if ($request->hasFile('visi_gambar')) {
            $tentang->visi_gambar = $request->file('visi_gambar')
                ->store('tentang', 'public');
        }

        if ($request->hasFile('visi_gambar_2')) {
            $tentang->visi_gambar_2 = $request->file('visi_gambar_2')
                ->store('tentang', 'public');
        }

        if ($request->hasFile('misi_gambar')) {
            $tentang->misi_gambar = $request->file('misi_gambar')
                ->store('tentang', 'public');
        }

        $tentang->save();

        return redirect()
            ->route('admin.tentang.index')
            ->with('success', 'Data Tentang berhasil diperbarui.');
    }
}