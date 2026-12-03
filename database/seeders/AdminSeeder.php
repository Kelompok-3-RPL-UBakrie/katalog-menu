<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $admins = [
            [
                'id_admin' => '1252001002',
                'nama'     => 'Michelle',
                'password' => Hash::make('admin123'),
                'role'     => 'admin',
            ],
            [
                'id_admin' => '1252001008',
                'nama'     => 'Reyvan',
                'password' => Hash::make('admin123'),
                'role'     => 'admin',
            ],
            [
                'id_admin' => '1252001011',
                'nama'     => 'Rafif',
                'password' => Hash::make('admin123'),
                'role'     => 'admin',
            ],
            [
                'id_admin' => '1252001003',
                'nama'     => 'Sahisnu',
                'password' => Hash::make('admin123'),
                'role'     => 'admin',
            ],
            [
                'id_admin' => '1252001006',
                'nama'     => 'Hafiz',
                'password' => Hash::make('admin123'),
                'role'     => 'admin',
            ],
        ];

        foreach ($admins as $admin) {
            Admin::updateOrCreate(['id_admin' => $admin['id_admin']], $admin);
        }
    }
}