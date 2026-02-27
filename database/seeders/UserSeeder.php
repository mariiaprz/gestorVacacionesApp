<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Vacation',
            'email' => 'admin.vacation@yopmail.com',
            'password' => Hash::make('admin123'),
            'rol' => 'admin',
            'email_verified_at' => Carbon::now(),
        ]);

        User::create([
            'name' => 'Gestor Vacation',
            'email' => 'gestor.vacation@yopmail.com',
            'password' => Hash::make('gestor123'),
            'rol' => 'advanced',
            'email_verified_at' => Carbon::now(),
        ]);

        User::factory()->count(10)->create();
    }
}