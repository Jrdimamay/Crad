<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash; 

class DatabaseSeeder extends Seeder
{

    public function run(): void
{
      User::create([
            'num' => 'SA-0001',
            'last_name' => 'Admin',
            'name' => 'Super',
            'middle_name' => 'Master',
            'role' => 'super_admin',
            'gender' => 'Male',
            'year' => null,
            'email' => 'salvadorjr670@gmail.com',
            'password' => Hash::make('superadmin123'), // 👉 gagamitin sa login
        ]);
    
    $this->call([
        PaymentSeeder::class,
    ]);
}
}
