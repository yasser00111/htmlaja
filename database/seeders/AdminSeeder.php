<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Admin default
        User::updateOrCreate(
            ['email' => 'admin@rumahku.id'],
            [
                'name'     => 'Administrator',
                'email'    => 'admin@rumahku.id',
                'password' => Hash::make('admin123'),
                'role'     => 'admin',
                'phone'    => '081234567890',
                'address'  => 'Jl. Sudirman No. 1, Jakarta Pusat',
            ]
        );

        // Demo user
        User::updateOrCreate(
            ['email' => 'user@rumahku.id'],
            [
                'name'     => 'Budi Santoso',
                'email'    => 'user@rumahku.id',
                'password' => Hash::make('user123'),
                'role'     => 'user',
                'phone'    => '081298765432',
                'address'  => 'Jl. Gatot Subroto No. 5, Jakarta Selatan',
            ]
        );

        $this->command->info('✅ Admin & user demo berhasil dibuat!');
        $this->command->table(
            ['Role', 'Email', 'Password'],
            [
                ['Admin', 'admin@rumahku.id', 'admin123'],
                ['User',  'user@rumahku.id',  'user123'],
            ]
        );
    }
}
