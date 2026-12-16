<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Kamar;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'nama' => 'Admin Hotel',
            'email' => 'admin@hotel.com',
            'password' => Hash::make('admin'),
            'role' => 'admin',
            'no_hp' => null,
        ]);

        User::create([
            'nama' => 'Rafi',
            'email' => 'rafi@hotel.com',
            'password' => Hash::make('rafi'),
            'role' => 'pengguna',
            'no_hp' => '1234567890',
        ]);

        Kamar::insert([
            [
                'nomor_kamar' => '101',
                'tipe_kamar' => 'Standard Room',
                'harga' => 350000,
                'fasilitas' => 'Kasur Queen, AC, TV LED, Wi-Fi Gratis, Kamar Mandi Dalam',
                'gambar' => 'kamar1.jpg',
                'status' => 'tersedia',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nomor_kamar' => '201',
                'tipe_kamar' => 'Deluxe Room',
                'harga' => 550000,
                'fasilitas' => 'Kasur King, AC, Smart TV, Wi-Fi, Balkon, Sarapan 2 Orang',
                'gambar' => 'kamar2.jpg',
                'status' => 'tersedia',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nomor_kamar' => '301',
                'tipe_kamar' => 'Suite Room',
                'harga' => 950000,
                'fasilitas' => 'Ruang Tamu, Kasur King, Bathtub, Smart TV 55", Sarapan & Minibar',
                'gambar' => 'kamar3.jpg',
                'status' => 'tersedia',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}