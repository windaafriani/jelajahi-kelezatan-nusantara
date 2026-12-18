<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kontak;
use Illuminate\Http\Request;

class KontakController extends Controller
{
    public function index()
    {
        $kontak = Kontak::latest()->paginate(10);

        return view('admin.kontak.index', compact('kontak'));
    }

    public function create()
    {
        return view('admin.kontak.create');
    }

    public function show(Kontak $kontak)
    {
        return view('admin.kontak.show', compact('kontak'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'alamat' => 'required',
            'telepon' => 'required',
            'email' => 'required|email',
            'maps' => 'nullable',
        ]);

        Kontak::create([
            'alamat' => $request->alamat,
            'telepon' => $request->telepon,
            'email' => $request->email,
            'maps' => $request->maps,
        ]);

        return redirect()
            ->route('admin.kontak.index')
            ->with('success', 'Data kontak berhasil ditambahkan.');
    }

    public function edit(Kontak $kontak)
    {
        return view('admin.kontak.edit', compact('kontak'));
    }

    public function update(Request $request, Kontak $kontak)
    {
        $request->validate([
            'alamat' => 'required',
            'telepon' => 'required',
            'email' => 'required|email',
            'maps' => 'nullable',
        ]);

        $kontak->update([
            'alamat' => $request->alamat,
            'telepon' => $request->telepon,
            'email' => $request->email,
            'maps' => $request->maps,
        ]);

        return redirect()
            ->route('admin.kontak.index')
            ->with('success', 'Data kontak berhasil diperbarui.');
    }

    public function destroy(Kontak $kontak)
    {
        $kontak->delete();

        return redirect()
            ->route('admin.kontak.index')
            ->with('success', 'Data kontak berhasil dihapus.');
    }
}
