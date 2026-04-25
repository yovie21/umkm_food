<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // optional: hapus kalau tidak butuh user
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
        ]);

        // 🔥 PANGGIL MENU SEEDER
        $this->call(MenuSeeder::class);
    }
}