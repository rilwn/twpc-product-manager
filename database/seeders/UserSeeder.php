<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'Alice Johnson', 'email' => 'alice@example.com'],
            ['name' => 'Bob Smith',     'email' => 'bob@example.com'],
            ['name' => 'Charlie Brown', 'email' => 'charlie@example.com'],
        ];

        foreach ($users as $userData) {
            $user = User::firstOrCreate(
                ['email' => $userData['email']],
                [
                    'name'       => $userData['name'],
                    'password'   => Hash::make('password'),
                    'is_admin'   => false,
                    'is_blocked' => false,
                ]
            );

            if ($user->wasRecentlyCreated) {
                $products = [
                    [
                        'name'        => 'Wireless Headphones',
                        'description' => 'Premium noise-cancelling headphones with 30hr battery life.',
                        'price'       => 129.99,
                    ],
                    [
                        'name'        => 'Mechanical Keyboard',
                        'description' => 'TKL layout with Cherry MX switches and RGB backlight.',
                        'price'       => 89.99,
                    ],
                    [
                        'name'        => 'USB-C Hub 7-in-1',
                        'description' => 'Multiport adapter with HDMI 4K, USB 3.0 and PD 100W.',
                        'price'       => 45.00,
                    ],
                ];

                foreach ($products as $product) {
                    Product::create([...$product, 'user_id' => $user->id]);
                }
            }
        }

        $this->command->info('✓ Demo users seeded (password: password)');
    }
}
