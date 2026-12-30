<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $password = Hash::make('password');

        $users = [
            [
                'email' => 'superadmin@sanoh.co.id',
                'name' => 'Administrator SHE Sanoh',
                'employee_id' => 'SNH-0001',
                'department' => 'IT & SHE-HRGA',
                'role' => User::ROLE_SUPER_ADMIN,
                'is_active' => true,
            ],
            [
                'email' => 'andi.rahmat@sanoh.co.id',
                'name' => 'Andi Rahmat, S.T.',
                'employee_id' => 'SNH-1024',
                'department' => 'SHE-HRGA',
                'role' => User::ROLE_SHE,
                'is_active' => true,
            ],
            [
                'email' => 'budi.santoso@sanoh.co.id',
                'name' => 'Budi Santoso',
                'employee_id' => 'SNH-2041',
                'department' => 'Logistik TPS B3',
                'role' => User::ROLE_GUDANG,
                'is_active' => true,
            ],
        ];

        foreach ($users as $userData) {
            User::query()->updateOrCreate(
                ['email' => $userData['email']],
                [
                    'name' => $userData['name'],
                    'employee_id' => $userData['employee_id'],
                    'department' => $userData['department'],
                    'role' => $userData['role'],
                    'is_active' => $userData['is_active'],
                    'email_verified_at' => now(),
                    'password' => $password,
                ]
            );
        }
    }
}
