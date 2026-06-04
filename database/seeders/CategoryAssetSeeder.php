<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CategoryAssetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        DB::table('category_assets')->truncate();
        Schema::enableForeignKeyConstraints();

        DB::table('category_assets')->insert([
            [
                'category_name' => 'Website',
                'category_description' => 'Pembuatan website untuk pengadaanx perusahaan BUMN',
                'created_at' => now(),
                'updated_at' => now(),
                'updated_by' => null,
            ],
            [
                'category_name' => 'Mobile App',
                'category_description' => 'Pengembangan aplikasi mobile berbasis Android dan iOS',
                'created_at' => now(),
                'updated_at' => now(),
                'updated_by' => null,
            ],
            [
                'category_name' => 'Infrastructure',
                'category_description' => 'Penyediaan infrastruktur IT seperti server dan jaringan',
                'created_at' => now(),
                'updated_at' => now(),
                'updated_by' => null,
            ],
            [
                'category_name' => 'Security',
                'category_description' => 'Layanan keamanan sistem dan audit keamanan IT',
                'created_at' => now(),
                'updated_at' => now(),
                'updated_by' => null,
            ],
        ]);
    }
}
