<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin SuratFlow',
            'email' => 'admin@smk1sumenep.sch.id',
            'password' => Hash::make('password123'), // ganti dengan password asli
            'is_active' => true,
            'bidang' => 'TU',
            'role' => 'admin',
        ]);
    }
}
