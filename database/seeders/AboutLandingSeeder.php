<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AboutLandingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        DB::table('about_landings')->truncate();
        Schema::enableForeignKeyConstraints();

        DB::table('about_landings')->insert([
            'header' => 'Tentang Kami',
            'description' => 'Kami adalah perusahaan yang bergerak di bidang solusi digital yang berfokus pada inovasi dan kualitas layanan terbaik untuk pelanggan.',

            'vision' => 'Menjadi perusahaan terdepan dalam solusi teknologi di Indonesia.',
            'mission' => 'Memberikan layanan terbaik, inovatif, dan berkelanjutan untuk mendukung pertumbuhan bisnis klien.',

            'quote_text' => 'Kesuksesan adalah hasil dari kerja keras, inovasi, dan komitmen.',
            'quote_author' => 'CEO Perusahaan',

            // gambar default null (karena upload via admin panel)
            'picture_1' => null,
            'picture_2' => null,
            'picture_3' => null,

            // audit
            'created_at' => now(),
            'updated_at' => now(),
            'updated_by' => null,
        ]);
    }
}
