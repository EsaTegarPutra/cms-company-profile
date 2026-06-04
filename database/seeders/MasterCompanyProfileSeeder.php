<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MasterCompanyProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->call([
            GeneralLandingSeeder::class,
            AboutLandingSeeder::class,
            BannerContentSeeder::class,
            CategoryAssetSeeder::class,
            AssetSeeder::class,
            FiturLandingSeeder::class,
            BoardCompanySeeder::class,
            EventLandingSeeder::class,
        ]);
    }
}
