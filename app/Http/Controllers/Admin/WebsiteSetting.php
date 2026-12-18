<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebsiteSetting extends Model
{
    protected $fillable = [
        'hero_title_top',
        'hero_title_bottom',
        'hero_description',
        'site_title',
        'navbar_brand',
        'nav_home',
        'nav_tentang',
        'nav_berita',
        'nav_galeri',
        'nav_kontak',
        'footer_title',
        'footer_description',
        'footer_email',
        'footer_phone',
        'footer_address',
        'footer_copyright',
    ];
}
