<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AssetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        DB::table('asset_companies')->truncate();
        Schema::enableForeignKeyConstraints();

        DB::table('asset_companies')->insert([
            [
                'title' => 'Company Profile Website',
                'summary' => 'Website profil perusahaan modern',
                'description' => 'Website lengkap dengan CMS dan SEO',

                'type' => 'Website',
                'category_id' => 1,
                'location' => 'Jakarta',

                'price' => 15000000,

                'discount_type' => 'percentage',
                'discount_value' => 10,
                'discount_start' => now(),
                'discount_end' => now()->addDays(30),

                // 'thumbnail' => 'assets/thumbnails/sample1.jpg',
                // 'photos' => json_encode([
                //     'assets/photos/sample1.jpg',
                //     'assets/photos/sample2.jpg'
                // ]),

                'thumbnail' => null,
                'photos' => null,

                'is_featured' => true,
                'is_active' => true,

                'created_by' => 1,
                'updated_by' => null,

                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Aplikasi Mobile E-Commerce',
                'summary' => 'Aplikasi jual beli online',
                'description' => 'Mobile app lengkap dengan payment gateway',

                'type' => 'Mobile App',
                'category_id' => 2,
                'location' => 'Bandung',

                'price' => 30000000,

                'discount_type' => 'fixed',
                'discount_value' => 5000000,
                'discount_start' => now(),
                'discount_end' => now()->addDays(15),

                'thumbnail' => null,
                'photos' => null,

                'is_featured' => false,
                'is_active' => true,

                'created_by' => 1,
                'updated_by' => null,

                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Setup Infrastruktur IT',
                'summary' => 'Server & jaringan perusahaan',
                'description' => 'Instalasi server, jaringan, dan security',

                'type' => 'Infrastructure',
                'category_id' => 3,
                'location' => 'Surabaya',

                'price' => 50000000,

                'discount_type' => null,
                'discount_value' => null,
                'discount_start' => null,
                'discount_end' => null,

                'thumbnail' => null,
                'photos' => null,

                'is_featured' => true,
                'is_active' => true,

                'created_by' => 1,
                'updated_by' => null,

                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Infrastruktur IT',
                'summary' => 'Jaringan perusahaan',
                'description' => 'Jaringan, dan security',

                'type' => 'Infrastructure',
                'category_id' => 3,
                'location' => 'Surabaya',

                'price' => 350000000,

                'discount_type' => null,
                'discount_value' => null,
                'discount_start' => null,
                'discount_end' => null,

                'thumbnail' => null,
                'photos' => null,

                'is_featured' => true,
                'is_active' => true,

                'created_by' => 1,
                'updated_by' => null,

                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
