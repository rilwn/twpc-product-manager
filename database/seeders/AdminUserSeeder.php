<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name'       => 'Super Admin',
                'password'   => Hash::make('password'),
                'is_admin'   => true,
                'is_blocked' => false,
            ]
        );

        $this->command->info('✓ Super Admin seeded: admin@example.com / password');
    }
}
