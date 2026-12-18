<?php

namespace App\Http\Controllers;

use App\Models\Berita;

class HomeController extends Controller
{
    public function index()
    {
        $makanan = [
            [
                'gambar' => 'assets/anh-nguyen-kcA-c3f_3FE-unsplash.jpg',
                'judul' => 'LOREM IPSUM',
                'deskripsi' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.'
            ],
            [
                'gambar' => 'assets/img-2.png',
                'judul' => 'LOREM IPSUM',
                'deskripsi' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.'
            ],
            [
                'gambar' => 'assets/img-3.png',
                'judul' => 'LOREM IPSUM',
                'deskripsi' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.'
            ],
            [
                'gambar' => 'assets/img-4.png',
                'judul' => 'LOREM IPSUM',
                'deskripsi' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.'
            ],
        ];

        $berita = Berita::latest()->take(5)->get();

        $galeri = [
            'fathul-abrar-T-qI_MI2EMA-unsplash.jpg',
            'brooke-lark-oaz0raysASk-unsplash.jpg',
            'monika-grabkowska-P1aohbiT-EY-unsplash.jpg',
            'brooke-lark-nBtmglfY0HU-unsplash.jpg',
            'michele-blackwell-rAyCBQTH7ws-unsplash.jpg',
            'sanket-shah-SVA7TyHxojY-unsplash.jpg',
        ];

        return view('home', compact(
            'makanan',
            'berita',
            'galeri'
        ));
    }
}