<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;

class WebsiteSettingController extends Controller
{
    public function index()
    {
        $setting = WebsiteSetting::firstOrCreate([], $this->defaults());

        return view('admin.website-settings.index', compact('setting'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'hero_title_top' => 'required|string|max:100',
            'hero_title_bottom' => 'required|string|max:150',
            'site_title' => 'required|string|max:100',
            'navbar_brand' => 'required|string|max:100',
            'nav_home' => 'required|string|max:50',
            'nav_tentang' => 'required|string|max:50',
            'nav_berita' => 'required|string|max:50',
            'nav_galeri' => 'required|string|max:50',
            'nav_kontak' => 'required|string|max:50',
            'footer_title' => 'required|string|max:100',
            'footer_description' => 'nullable|string|max:1000',
            'footer_email' => 'nullable|email|max:255',
            'footer_phone' => 'nullable|string|max:50',
            'footer_address' => 'nullable|string|max:255',
            'footer_copyright' => 'nullable|string|max:255',
        ]);

        WebsiteSetting::firstOrCreate([], $this->defaults())->update($data);

        return back()->with('success', 'Pengaturan website berhasil disimpan.');
    }

    private function defaults(): array
    {
        return [
            'hero_title_top' => 'NIKMATI',
            'hero_title_bottom' => 'KELEZATAN NUSANTARA',
            'site_title' => 'Tasty Food - Healthy Tasty Food',
            'navbar_brand' => 'TASTY FOOD',
            'nav_home' => 'HOME',
            'nav_tentang' => 'TENTANG',
            'nav_berita' => 'BERITA',
            'nav_galeri' => 'GALERI',
            'nav_kontak' => 'KONTAK',
            'footer_title' => 'Tasty Food',
            'footer_description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.',
            'footer_email' => 'tastyfood@gmail.com',
            'footer_phone' => '+62 812 3456 7890',
            'footer_address' => 'Kota Bandung, Jawa Barat',
            'footer_copyright' => 'Copyright ©2023 All rights reserved',
        ];
    }
}
