<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tentangs', function (Blueprint $table) {
            $table->text('visi')->nullable();
            $table->text('misi')->nullable();
            $table->string('gambar_2')->nullable();
            $table->string('visi_gambar')->nullable();
            $table->string('visi_gambar_2')->nullable();
            $table->string('misi_gambar')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('tentangs', function (Blueprint $table) {
            $table->dropColumn([
                'visi',
                'misi',
                'gambar_2',
                'visi_gambar',
                'visi_gambar_2',
                'misi_gambar'
            ]);
        });
    }
};