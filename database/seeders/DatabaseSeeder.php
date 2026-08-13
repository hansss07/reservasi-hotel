<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Kamar;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'nama' => 'admin1',
            'email' => 'admin@gmail.com',
            'hp' => '081234567891',
            'password' => bcrypt('admin123'),
            'role' => 'admin', 
        ]);

        User::create([
            'nama' => 'raihan',
            'email' => 'raihan@gmail.com',
            'hp' => '081234567892',
            'password' => bcrypt('raihan123'),
            'role' => 'customer',
        ]);
    }
}
