<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('website_settings', function (Blueprint $table) {
            $table->string('hero_title_top', 100)->default('NIKMATI');
            $table->string('hero_title_bottom', 150)->default('KELEZATAN NUSANTARA');
        });
    }

    public function down(): void
    {
        Schema::table('website_settings', function (Blueprint $table) {
            $table->dropColumn(['hero_title_top', 'hero_title_bottom']);
        });
    }
};
