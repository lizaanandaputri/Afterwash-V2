<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('services')->insert([
            [
                'name'           => 'Cuci Komplit Kiloan',
                'unit'           => 'kg',
                'price'          => 7000,
                'estimated_days' => 2,
                'description'    => 'Cuci bersih, kering, dan setrika wangi',
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'name'           => 'Cuci Express (1 Hari)',
                'unit'           => 'kg',
                'price'          => 12000,
                'estimated_days' => 1,
                'description'    => 'Layanan kilat selesai dalam 24 jam',
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'name'           => 'Setrika Saja',
                'unit'           => 'kg',
                'price'          => 5000,
                'estimated_days' => 1,
                'description'    => 'Khusus setrika rapi dan pewangi',
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'name'           => 'Cuci Bed Cover',
                'unit'           => 'pcs',
                'price'          => 25000,
                'estimated_days' => 3,
                'description'    => 'Cuci dan pengeringan khusus bed cover',
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
        ]);
    }
}