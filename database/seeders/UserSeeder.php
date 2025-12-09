<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Create roles if they don't exist
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $userRole = Role::firstOrCreate(['name' => 'user']);

        // Create admin user
        $admin = User::firstOrCreate(
            ['email' => 'admin@smartsph.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'email_verified_at' => now()
            ]
        );
        $admin->assignRole('admin');

        UserProfile::create([
            'user_id' => $admin->id,
            'first_name' => 'Admin',
            'last_name' => 'User',
            'phone' => '+1234567890',
            'address' => '123 Admin Street',
            'city' => 'Admin Municipal',
            'state' => 'Admin State',
            'zip' => '12345',
            'country' => 'Admin Country'
        ]);

        // Create regular users
        $users = [
            [
                'name' => 'John Doe',
                'email' => 'john@example.com',
                'password' => 'password'
            ],
            [
                'name' => 'Jane Smith',
                'email' => 'jane@example.com',
                'password' => 'password'
            ],
            [
                'name' => 'Bob Johnson',
                'email' => 'bob@example.com',
                'password' => 'password'
            ]
        ];

        foreach ($users as $userData) {
            $user = User::firstOrCreate(
                ['email' => $userData['email']],
                [
                    'name' => $userData['name'],
                    'password' => Hash::make($userData['password']),
                    'email_verified_at' => now()
                ]
            );
            $user->assignRole('user');

            UserProfile::create([
                'user_id' => $user->id,
                'first_name' => explode(' ', $userData['name'])[0],
                'last_name' => explode(' ', $userData['name'])[1] ?? '',
                'phone' => '+123456789' . rand(1, 9),
                'address' => rand(100, 999) . ' ' . ['Main', 'Oak', 'Pine', 'Elm'][rand(0, 3)] . ' Street',
                'city' => ['New York', 'Los Angeles', 'Chicago', 'Houston'][rand(0, 3)],
                'state' => ['NY', 'CA', 'IL', 'TX'][rand(0, 3)],
                'zip' => str_pad(rand(10000, 99999), 5, '0', STR_PAD_LEFT),
                'country' => 'United States'
            ]);
        }
    }
}