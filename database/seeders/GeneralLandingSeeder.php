<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class GeneralLandingSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        DB::table('general_landings')->truncate();
        Schema::enableForeignKeyConstraints();

        DB::table('general_landings')->insert([
            // Branding
            'company_name' => 'PT Contoh Perusahaan',
            'title' => 'Website Resmi PT Contoh',
            'tagline' => 'Solusi Terbaik untuk Bisnis Anda',

            // Kontak
            'area_code' => '+62',
            'email' => 'info@contoh.com',
            'phone_number' => '81234567890',
            'address' => 'Jl. Contoh Alamat No. 123, Jakarta',

            // Operasional
            'start_day' => 'Senin',
            'end_day' => 'Jumat',
            'start_time' => '08:00:00',
            'end_time' => '17:00:00',

            // Sosial Media
            'facebook' => 'https://facebook.com/contoh',
            'instagram' => 'https://instagram.com/contoh',
            'youtube' => 'https://youtube.com/@contoh',
            'tiktok' => 'https://tiktok.com/@contoh',
            'twitter' => 'https://twitter.com/contoh',

            // SEO
            'meta_title' => 'PT Contoh Perusahaan',
            'meta_keywords' => 'perusahaan, jasa, solusi bisnis',
            'meta_description' => 'PT Contoh adalah perusahaan yang menyediakan solusi bisnis terbaik.',

            // Asset (default null dulu)
            'logo' => null,
            'favicon' => null,

            // System
            'maintenance_mode' => false,

            // Audit
            'created_at' => now(),
            'updated_at' => now(),
            'updated_by' => null,
        ]);
    }
}
