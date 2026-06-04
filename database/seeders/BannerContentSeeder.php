<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class BannerContentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        DB::table('banner_contents')->truncate();
        Schema::enableForeignKeyConstraints();

        DB::table('banner_contents')->insert([
            'title' => 'Selamat Datang di Website Kami',
            'description' => 'Kami menyediakan solusi terbaik untuk kebutuhan bisnis Anda dengan teknologi modern dan tim profesional.',

            'button_1' => 'Pelajari Lebih Lanjut',
            'button_1_url' => '/about',

            'button_2' => 'Hubungi Kami',
            'button_2_url' => '/contact',

            // audit
            'created_at' => now(),
            'updated_at' => now(),
            'updated_by' => null,
        ]);
    }
}
