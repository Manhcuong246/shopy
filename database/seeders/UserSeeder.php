<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Admin',
                'email' => 'admin@example.com',
                'phone' => '0901234567',
                'address' => '123 Đường ABC, Quận 1, TP.HCM',
                'role' => User::ROLE_ADMIN,
                'password' => Hash::make('password'),
            ],
            [
                'name' => 'Nhân viên Demo',
                'email' => 'nhanvien@example.com',
                'phone' => '0912345000',
                'address' => '456 Đường XYZ, Quận 3, TP.HCM',
                'role' => User::ROLE_EMPLOYEE,
                'password' => Hash::make('password'),
            ],
            [
                'name' => 'Nguyễn Văn A',
                'email' => 'nguyenvana@example.com',
                'phone' => '0912345678',
                'address' => '456 Đường XYZ, Quận 3, TP.HCM',
                'role' => User::ROLE_CUSTOMER,
                'password' => Hash::make('password'),
            ],
            [
                'name' => 'Trần Thị B',
                'email' => 'tranthib@example.com',
                'phone' => '0987654321',
                'address' => '789 Đường DEF, Quận 7, TP.HCM',
                'role' => User::ROLE_CUSTOMER,
                'password' => Hash::make('password'),
            ],
            [
                'name' => 'Lê Văn C',
                'email' => 'levanc@example.com',
                'phone' => '0978123456',
                'address' => '321 Đường GHI, Quận Bình Thạnh, TP.HCM',
                'role' => User::ROLE_CUSTOMER,
                'password' => Hash::make('password'),
            ],
            [
                'name' => 'Khách Demo',
                'email' => 'user@example.com',
                'phone' => '0900000001',
                'address' => 'Demo address',
                'role' => User::ROLE_CUSTOMER,
                'password' => Hash::make('password'),
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                $user
            );
        }
    }
}
