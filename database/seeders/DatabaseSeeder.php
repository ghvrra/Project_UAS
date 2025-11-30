<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Material;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. User Admin
        User::create([
            'name' => 'Admin Pabrik',
            'username' => 'admin',
            'email' => 'admin@sim.com',
            'password' => Hash::make('password'), // Password default
            'role' => 'Admin',
            'status' => 'Aktif'
        ]);

       User::create([
            'name' => 'Budi Manajer',
            'username' => 'manajer', 
            'email' => 'manajer@sim.com',
            'password' => Hash::make('password'), 
            'role' => 'Manajer Produksi'

        ]);

        User::create([
            'name' => 'Siti Gudang',
            'username' => 'gudang', 
            'email' => 'gudang@sim.com',
            'password' => Hash::make('password'), 
            'role' => 'Staff Gudang'

        ]);

        User::create([
            'name' => 'Andi Operator',
            'username' => 'operator', 
            'email' => 'operator@sim.com',
            'password' => Hash::make('password'), 
            'role' => 'Operator Produksi'
        ]);
    }
}