<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
{
    User::create([
        'name' => 'Warga Percobaan',
        'email' => 'warga@mail.com', // Tetap isi email sebagai fallback Laravel
        'nik' => '5301101806950001', // Isi dengan NIK 16 digit
        'password' => Hash::make('qwerty11'), // Ini akan di-hash otomatis ke Bcrypt
        'role' => 'warga',
    ]);
}
}