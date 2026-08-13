<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Kamar;

class KamarSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Kamar::create([
            'nomor_kamar' => 'k101',
            'type_kamar' => 'single',
            'harga' => 300000,
            'status' => 'tersedia',
            'deskripsi' => 'Kamar single nyaman untuk satu orang.',
            'foto' => null,
        ]);

        Kamar::create([
            'nomor_kamar' => 'k102',
            'type_kamar' => 'double',
            'harga' => 500000,
            'status' => 'tersedia',
            'deskripsi' => 'Kamar double dengan fasilitas lengkap.',
            'foto' => null,
        ]);

        Kamar::create([
            'nomor_kamar' => 'k201',
            'type_kamar' => 'suite',
            'harga' => 1000000,
            'status' => 'perbaikan',
            'deskripsi' => 'Kamar suite mewah dengan fasilitas premium.',
            'foto' => null,
        ]);
    }
}
