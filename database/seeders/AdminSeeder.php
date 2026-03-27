<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Buat role
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $kasirRole = Role::firstOrCreate(['name' => 'kasir']);

        // Buat akun admin
        $admin = User::firstOrCreate(
            ['email' => 'admin@kasyntra.com'],
            [
                'name'     => 'Administrator',
                'password' => bcrypt('!admin123'),
            ]
        );

        $admin->assignRole($adminRole);
    }
}