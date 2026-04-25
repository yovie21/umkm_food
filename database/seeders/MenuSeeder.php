<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Menu;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        Menu::insert([
            ['nama' => 'Nasi Goreng', 'harga' => 15000],
            ['nama' => 'Mie Ayam', 'harga' => 12000],
            ['nama' => 'Ayam Geprek', 'harga' => 18000],
            ['nama' => 'Bakso', 'harga' => 13000],
            ['nama' => 'Sate Ayam', 'harga' => 20000],
            ['nama' => 'Es Teh', 'harga' => 5000],
            ['nama' => 'Jus Alpukat', 'harga' => 10000],
            ['nama' => 'Kopi Hitam', 'harga' => 8000],
        ]);
    }
}