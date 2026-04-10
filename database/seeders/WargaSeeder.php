<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class WargaSeeder extends Seeder
{
    public function run(): void
{
    User::create([
        'name' => 'Warga Percobaan',
        'email' => 'warga@mail.com', // Tetap isi email sebagai fallback Laravel
        'login' => '1234567890123456', // Isi dengan NIK 16 digit
        'password' => Hash::make('warga123'), // Ini akan di-hash otomatis ke Bcrypt
        'role' => 'warga',
    ]);
}
   
}
