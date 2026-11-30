<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Admin KitLab',
            'email'    => 'admin@kitlab.test',
            'role'     => 'admin',
            'password' => Hash::make('admin123'),
        ]);

        User::create([
            'name'     => 'Abey Mahasiswa',
            'email'    => 'mahasiswa@kitlab.test',
            'role'     => 'mahasiswa',
            'password' => Hash::make('mhs123'),
        ]);
    }
}