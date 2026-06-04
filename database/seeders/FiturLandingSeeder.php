<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class FiturLandingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        DB::table('feature_landings')->truncate();
        Schema::enableForeignKeyConstraints();

        DB::table('feature_landings')->insert([
            [
                'title' => 'Website',
                'subtitle' => 'Pembuatan website untuk pengadaanx perusahaan BUMN',
                'icon' => 'bi bi-star',
                'created_at' => now(),
                'updated_at' => now(),
                'updated_by' => null,
            ],
            [
                'title' => 'Mobile App',
                'subtitle' => 'Pengembangan aplikasi mobile berbasis Android dan iOS',
                'icon' => 'bi bi-star',
                'created_at' => now(),
                'updated_at' => now(),
                'updated_by' => null,
            ],
            [
                'title' => 'Infrastructure',
                'subtitle' => 'Penyediaan infrastruktur IT seperti server dan jaringan',
                'icon' => 'bi bi-star',
                'created_at' => now(),
                'updated_at' => now(),
                'updated_by' => null,
            ],
        ]);
    }
}
