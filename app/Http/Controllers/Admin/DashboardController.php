<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\Galeri;
use App\Models\Pesan;
use App\Models\Kontak;
use App\Models\Tentang;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBerita=Berita::count();
        $totalGaleri=Galeri::count();
        $totalPesan=Pesan::count();
        $totalKontak=Kontak::count();
        $totalTentang=Tentang::count();

        $beritaTerbaru=Berita::latest()->take(5)->get();

        return view('admin.dashboard',compact(
            
            'totalBerita',
            'totalGaleri',
            'totalPesan',
            'totalKontak',
            'totalTentang',
            'beritaTerbaru'
        ));
    }
}