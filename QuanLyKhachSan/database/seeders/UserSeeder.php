<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Tạo Admin
        User::create([
            'name' => 'Admin UTT',
            'email' => 'admin@utt.com',
            'phone' => '0123456789',
            'password' => Hash::make('123456'),
            'role' => 'admin',
            'status' => 'active',
            'email_verified_at' => now(),
        ]);

        // Tạo Customer mẫu
        User::create([
            'name' => 'Nguyễn Văn A',
            'email' => 'customer@gmail.com',
            'phone' => '0987654321',
            'password' => Hash::make('123456'),
            'address' => 'Hà Nội, Việt Nam',
            'date_of_birth' => '1990-01-01',
            'gender' => 'male',
            'role' => 'customer',
            'status' => 'active',
            'email_verified_at' => now(),
        ]);

        // Tạo thêm 5 customers mẫu
        $customers = [
            [
                'name' => 'Trần Thị B',
                'email' => 'trantb@gmail.com',
                'phone' => '0912345678',
                'gender' => 'female',
                'address' => 'TP Hồ Chí Minh',
            ],
            [
                'name' => 'Lê Văn C',
                'email' => 'levanc@gmail.com',
                'phone' => '0923456789',
                'gender' => 'male',
                'address' => 'Đà Nẵng',
            ],
            [
                'name' => 'Phạm Thị D',
                'email' => 'phamthid@gmail.com',
                'phone' => '0934567890',
                'gender' => 'female',
                'address' => 'Hải Phòng',
            ],
            [
                'name' => 'Hoàng Văn E',
                'email' => 'hoangvane@gmail.com',
                'phone' => '0945678901',
                'gender' => 'male',
                'address' => 'Cần Thơ',
            ],
            [
                'name' => 'Vũ Thị F',
                'email' => 'vuthif@gmail.com',
                'phone' => '0956789012',
                'gender' => 'female',
                'address' => 'Nghệ An',
            ],
        ];

        foreach ($customers as $customer) {
            User::create([
                'name' => $customer['name'],
                'email' => $customer['email'],
                'phone' => $customer['phone'],
                'password' => Hash::make('123456'),
                'address' => $customer['address'],
                'gender' => $customer['gender'],
                'role' => 'customer',
                'status' => 'active',
                'email_verified_at' => now(),
            ]);
        }
    }
}