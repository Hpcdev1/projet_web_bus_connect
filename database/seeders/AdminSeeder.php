<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        User::create([
            'first_name' => 'Super' ,
            'last_name' => 'Admin' ,
            'email' => 'superadmin@gmail.com' ,
            'email_verified_at' => now(),
            'country_code' => '+225' ,
            'phone' => '54541275' ,
            'status' => 'active' ,
            'password' => Hash::make('superadmin123') ,
            'role' => 'admin' ,
        ]);
    }
}
