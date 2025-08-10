<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Navbar;


class NavbarSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Guest
        Navbar::insert([
            ['role' => 'guest', 'label' => 'Beranda', 'link' => '/'],
            ['role' => 'guest', 'label' => 'Peta Pangan Lokal', 'link' => '/peta'],
            ['role' => 'guest', 'label' => 'Artikel & Tips', 'link' => '/artikel'],
        ]);

        // User Umum
        Navbar::insert([
            ['role' => 'user', 'label' => 'Beranda', 'link' => '/'],
            ['role' => 'user', 'label' => 'Telusuri Gizi', 'link' => '/telusuri-gizi'],
            ['role' => 'user', 'label' => 'Edukasi Gizi', 'link' => '/edukasi'],
            ['role' => 'user', 'label' => 'Peta Pangan', 'link' => '/peta'],
            ['role' => 'user', 'label' => 'Artikel & Tips', 'link' => '/artikel'],
            ['role' => 'user', 'label' => 'Hitung Nutrisi', 'link' => '/hitung-nutrisi'],
            ['role' => 'user', 'label' => 'Rekomendasi Menu', 'link' => '/rekomendasi'],
        ]);

        // UMKM
        Navbar::insert([
            ['role' => 'umkm', 'label' => 'Beranda', 'link' => '/'],
            ['role' => 'umkm', 'label' => 'Hitung Label Gizi', 'link' => '/hitung-label'],
            ['role' => 'umkm', 'label' => 'Peta Pangan Lokal', 'link' => '/peta'],
            ['role' => 'umkm', 'label' => 'Artikel & Tips', 'link' => '/artikel'],
            ['role' => 'umkm', 'label' => 'Dashboard Produk', 'link' => '/produk'],
        ]);
    }
}
