<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AccountSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            [
                'match' => ['email' => 'superadmin@desa.id'],
                'data' => [
                    'name' => 'Super Admin Desa Camplong II',
                    'nik' => null,
                    'password' => Hash::make('admin12345'),
                ],
                'role' => 'super_admin',
            ],
            [
                'match' => ['email' => 'admin@desa.id'],
                'data' => [
                    'name' => 'Admin Layanan Desa Camplong II',
                    'nik' => null,
                    'password' => Hash::make('admin12345'),
                ],
                'role' => 'admin',
            ],
            [
                'match' => ['email' => 'warga@mail.com'],
                'data' => [
                    'name' => 'Warga Percobaan',
                    'nik' => '5301101806950001',
                    'password' => Hash::make('warga12345'),
                ],
                'role' => 'warga',
            ],
            [
                'match' => ['email' => 'yohanis.faot@mail.com'],
                'data' => [
                    'name' => 'Yohanis Faot',
                    'nik' => '5301101204900002',
                    'password' => Hash::make('warga12345'),
                ],
                'role' => 'warga',
            ],
        ];

        foreach ($accounts as $account) {
            $user = User::withTrashed()->updateOrCreate($account['match'], $account['data']);

            if ($user->trashed()) {
                $user->restore();
            }

            $user->role = $account['role'];
            $user->save();
        }
    }
}

