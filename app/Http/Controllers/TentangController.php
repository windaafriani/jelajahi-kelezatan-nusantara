<?php

namespace App\Http\Controllers;

use App\Models\Tentang;

class TentangController extends Controller
{
    public function index()
    {
        $tentang = Tentang::first();

        return view('tentang', compact('tentang'));
    }
}