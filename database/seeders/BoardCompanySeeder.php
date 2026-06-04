<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class BoardCompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        DB::table('board_companies')->truncate();
        Schema::enableForeignKeyConstraints();

        DB::table('board_companies')->insert([
            [
                'name' => 'John Doe',
                'address' => 'Jakarta, Indonesia',
                'position' => 'Direktur Utama',
                'phone_number' => '08123456789',
                'photo' => null,
                'created_at' => now(),
                'updated_at' => now(),
                'updated_by' => null,
            ],
            [
                'name' => 'Clara Smith',
                'address' => 'Jaakarta Selatan, Indonesia',
                'position' => 'Admin',
                'phone_number' => '08123456789',
                'photo' => null,
                'created_at' => now(),
                'updated_at' => now(),
                'updated_by' => null,
            ],
            [
                'name' => 'Michael Johnson',
                'address' => 'Jl Senopati Dalam',
                'position' => 'Staff',
                'phone_number' => '08123456789',
                'photo' => null,
                'created_at' => now(),
                'updated_at' => now(),
                'updated_by' => null,
            ],
            [
                'name' => 'Emily Davis',
                'address' => 'Semarang, Indonesia',
                'phone_number' => '08123456789',
                'photo' => null,
                'position' => 'Staff',
                'created_at' => now(),
                'updated_at' => now(),
                'updated_by' => null,
            ],
        ]);
    }
}
